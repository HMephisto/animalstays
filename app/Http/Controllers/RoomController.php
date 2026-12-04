<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomSearchRequest;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(RoomSearchRequest $request): View
    {
        $rooms = Room::query()
            ->where('aktif', true)
            ->orderBy('harga_per_hari')
            ->orderBy('id')
            ->get();

        [$checkIn, $checkOut, $nights] = $this->dates($request);
        $availability = [];
        $photos = [];

        foreach ($rooms as $room) {
            $photos[$room->id] = $this->photoUrl($room);

            if ($checkIn !== null && $checkOut !== null) {
                $availability[$room->id] = [
                    'remaining' => $room->sisaKuota($checkIn, $checkOut),
                    'total' => $room->hitungTotal($checkIn, $checkOut),
                ];
            }
        }

        $allUnavailable = $rooms->isNotEmpty() && $availability !== []
            && collect($availability)->every(fn (array $stay) => $stay['remaining'] === 0);

        return view('rooms.index', compact(
            'rooms', 'checkIn', 'checkOut', 'nights', 'availability', 'photos', 'allUnavailable'
        ));
    }

    public function show(RoomSearchRequest $request, Room $room): View
    {
        abort_unless($room->aktif, 404);

        [$checkIn, $checkOut, $nights] = $this->dates($request);
        $remaining = null;
        $total = null;

        if ($checkIn !== null && $checkOut !== null) {
            $remaining = $room->sisaKuota($checkIn, $checkOut);
            $total = $room->hitungTotal($checkIn, $checkOut);
        }

        $photo = $this->photoUrl($room);
        $isAdmin = $request->user()?->isAdmin() ?? false;

        return view('rooms.show', compact(
            'room', 'checkIn', 'checkOut', 'nights', 'remaining', 'total', 'photo', 'isAdmin'
        ));
    }

    private function dates(RoomSearchRequest $request): array
    {
        $dates = $request->validated();
        $checkIn = $dates['tgl_masuk'] ?? null;
        $checkOut = $dates['tgl_keluar'] ?? null;
        $nights = $checkIn !== null && $checkOut !== null
            ? (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut))
            : 0;

        return [$checkIn, $checkOut, $nights];
    }

    private function photoUrl(Room $room): ?string
    {
        return $room->foto && Storage::disk('public')->exists($room->foto)
            ? $room->foto_url
            : null;
    }
}
