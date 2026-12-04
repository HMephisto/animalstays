<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\BookingRequest;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    private const STATUS_LABELS = [
        'pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Checked in',
        'completed' => 'Completed', 'cancelled' => 'Cancelled',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'filter' => ['nullable', Rule::in(['all', 'upcoming', 'past'])],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS_LABELS))],
        ]);
        $filter = $filters['filter'] ?? 'all';
        $status = $filters['status'] ?? null;
        $bookings = $request->user()->bookings()->with(['pet', 'room'])
            ->when($filter === 'upcoming', fn ($q) => $q->aktif()->whereDate('tgl_keluar', '>', today()))
            ->when($filter === 'past', fn ($q) => $q->where(function ($q) {
                $q->whereIn('status', ['completed', 'cancelled'])->orWhereDate('tgl_keluar', '<=', today());
            }))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('tgl_masuk')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('customer.bookings.index', compact('bookings', 'filter', 'status') + ['statuses' => self::STATUS_LABELS]);
    }

    public function create(BookingRequest $request): View
    {
        $data = $request->validated();
        $request->session()->put('customer.booking_draft', array_intersect_key($data, array_flip(['room_id', 'pet_id', 'tgl_masuk', 'tgl_keluar'])));
        $rooms = Room::where('aktif', true)->orderBy('harga_per_hari')->get();
        $pets = $request->user()->pets()->orderBy('nama')->get();
        $room = isset($data['room_id']) ? Room::find($data['room_id']) : null;
        $hasDates = ! empty($data['tgl_masuk']) && ! empty($data['tgl_keluar']);
        $available = $room && $hasDates ? $room->tersedia($data['tgl_masuk'], $data['tgl_keluar']) : null;
        $total = $room && $hasDates ? $room->hitungTotal($data['tgl_masuk'], $data['tgl_keluar']) : null;
        $priceValid = $total === null || ($total >= 0 && $total <= 4294967295);

        return view('customer.bookings.create', compact('rooms', 'pets', 'room', 'data', 'available', 'total', 'priceValid'));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['room_id', 'pet_id', 'tgl_masuk', 'tgl_keluar', 'catatan']);
        $booking = DB::transaction(function () use ($request, $data) {
            // All customer creations serialize on the room, then on the pet.
            $room = Room::whereKey($data['room_id'])->lockForUpdate()->firstOrFail();
            $pet = $request->user()->pets()->whereKey($data['pet_id'])->lockForUpdate()->firstOrFail();
            if ($pet->bookings()->aktif()->bertabrakan($data['tgl_masuk'], $data['tgl_keluar'])->lockForUpdate()->first()) {
                throw ValidationException::withMessages(['pet_id' => 'This pet already has an active booking overlapping these dates.'])->redirectTo(route('bookings.create'));
            }
            if (! $room->tersedia($data['tgl_masuk'], $data['tgl_keluar'])) {
                throw ValidationException::withMessages(['room_id' => 'This room is no longer available for those dates. Please choose another room or dates.'])->redirectTo(route('bookings.create'));
            }
            $total = $room->hitungTotal($data['tgl_masuk'], $data['tgl_keluar']);
            if ($total < 0 || $total > 4294967295) {
                throw ValidationException::withMessages(['room_id' => 'The price for this stay is outside the supported range. Please contact the team.'])->redirectTo(route('bookings.create'));
            }

            return $request->user()->bookings()->create([
                'room_id' => $room->id, 'pet_id' => $pet->id,
                'tgl_masuk' => $data['tgl_masuk'], 'tgl_keluar' => $data['tgl_keluar'],
                'catatan' => $data['catatan'] ?? null, 'total_harga' => $total, 'status' => 'pending',
            ]);
        }, 3);

        $request->session()->forget('customer.booking_draft');

        return redirect()->route('bookings.success', $booking->id);
    }

    public function show(Request $request, string $booking): View
    {
        return view('customer.bookings.show', $this->details($request, $booking));
    }

    public function success(Request $request, string $booking): View|RedirectResponse
    {
        $data = $this->details($request, $booking);
        if ($data['booking']->status !== 'pending') {
            return redirect()->route('bookings.show', $booking);
        }

        return view('customer.bookings.success', $data);
    }

    public function confirmCancel(Request $request, string $booking): View|RedirectResponse
    {
        $data = $this->details($request, $booking);
        if (! $data['booking']->dapatDibatalkan()) {
            return redirect()->route('bookings.show', $booking)->with('status', 'Cancellation is not available for this booking.');
        }
        $now = now();
        $data['refundPercent'] = $data['booking']->persenRefund($now);
        $data['refundAmount'] = $data['booking']->jumlahRefund($now);

        return view('customer.bookings.cancel', $data);
    }

    public function cancel(Request $request, string $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking) {
            $record = $request->user()->bookings()->whereKey($booking)->lockForUpdate()->firstOrFail();
            if (! $record->dapatDibatalkan()) {
                throw ValidationException::withMessages(['cancel' => 'This booking can no longer be cancelled.']);
            }
            $now = now();
            $changed = $request->user()->bookings()->whereKey($record->id)->where('status', $record->status)->update([
                'status' => 'cancelled', 'refund_persen' => $record->persenRefund($now),
                'jumlah_refund' => $record->jumlahRefund($now), 'dibatalkan_pada' => $now,
            ]);
            if ($changed !== 1) {
                throw ValidationException::withMessages(['cancel' => 'The booking status changed. Please refresh and try again.']);
            }
        }, 3);

        return redirect()->route('bookings.show', $booking)->with('status', 'Your booking has been cancelled. No money has been transferred by this application.');
    }

    private function details(Request $request, string $booking): array
    {
        return [
            'booking' => $request->user()->bookings()->with(['room', 'pet', 'user'])->findOrFail($booking),
            'statuses' => self::STATUS_LABELS,
        ];
    }
}
