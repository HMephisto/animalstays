<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        // Filter status dari ?status=...; nilai di luar daftar diabaikan
        $status = (string) $request->query('status');
        if (! array_key_exists($status, Booking::STATUS_LABEL)) {
            $status = null;
        }

        $bookings = Booking::with(['user', 'pet', 'room'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
            'daftarStatus' => Booking::STATUS_LABEL,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'pet', 'room']);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'daftarStatus' => Booking::STATUS_LABEL,
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUS_LABEL))],
        ], [
            'status.required' => 'Pilih status booking terlebih dahulu.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $baru = $request->input('status');

        if ($baru === $booking->status) {
            return back()->with('error', 'Status tidak berubah. Pilih status baru terlebih dahulu.');
        }

        // Hanya boleh maju satu langkah (alur) atau dibatalkan
        if (! in_array($baru, $booking->statusTujuan(), true)) {
            return back()->with('error', "Status tidak dapat diubah dari {$booking->status_label} ke " . Booking::STATUS_LABEL[$baru] . '.');
        }

        if ($baru === 'cancelled') {
            $persen = $booking->persenRefund();
            $jumlah = $booking->jumlahRefund();

            $changed = Booking::whereKey($booking->id)->where('status', $booking->status)->update([
                'status' => 'cancelled',
                'refund_persen' => $persen,
                'jumlah_refund' => $jumlah,
                'dibatalkan_pada' => now(),
            ]);

            if ($changed !== 1) {
                return back()->with('error', 'Status booking telah berubah. Muat ulang halaman sebelum mencoba lagi.');
            }

            return redirect()
                ->route('admin.bookings.show', $booking)
                ->with('success', "Booking {$booking->kode} dibatalkan. Refund {$persen}% (Rp " . number_format($jumlah, 0, ',', '.') . ').');
        }

        $changed = Booking::whereKey($booking->id)->where('status', $booking->status)
            ->update(['status' => $baru]);

        if ($changed !== 1) {
            return back()->with('error', 'Status booking telah berubah. Muat ulang halaman sebelum mencoba lagi.');
        }

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', "Status booking {$booking->kode} diubah menjadi " . Booking::STATUS_LABEL[$baru] . '.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        // Hewan yang sedang menginap tidak boleh hilang dari catatan
        if ($booking->status === 'checked_in') {
            return back()->with('error', "Booking {$booking->kode} berstatus Check-in (hewan sedang menginap) dan tidak dapat dihapus. Selesaikan booking terlebih dahulu.");
        }

        $kode = $booking->kode;
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Booking {$kode} berhasil dihapus.");
    }
}