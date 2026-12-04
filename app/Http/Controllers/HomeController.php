<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeSearchRequest;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(HomeSearchRequest $request): View
    {
        $rooms = Room::query()
            ->where('aktif', true)
            ->orderBy('harga_per_hari')
            ->orderBy('id')
            ->get();

        $dates = $request->validated();
        $checkIn = $dates['tgl_masuk'] ?? null;
        $checkOut = $dates['tgl_keluar'] ?? null;
        $nights = 0;
        $availability = [];
        $minPrice = $rooms->min('harga_per_hari');

        if ($checkIn !== null && $checkOut !== null) {
            $nights = (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));

            foreach ($rooms as $room) {
                $availability[$room->id] = [
                    'remaining' => $room->sisaKuota($checkIn, $checkOut),
                    'total' => $room->hitungTotal($checkIn, $checkOut),
                ];
            }
        }

        return view('welcome', compact(
            'rooms', 'checkIn', 'checkOut', 'nights', 'availability', 'minPrice'
        ));
    }
}
