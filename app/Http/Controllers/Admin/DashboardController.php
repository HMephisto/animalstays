<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Booking dengan jadwal check-in hari ini yang masih berjalan
        $bookingHariIni = Booking::with(['user', 'pet', 'room'])
            ->aktif()
            ->whereDate('tgl_masuk', today())
            ->latest()
            ->get();

        // Hewan yang sedang menginap (sudah check-in, belum selesai)
        $sedangMenginap = Booking::with(['user', 'pet', 'room'])
            ->where('status', 'checked_in')
            ->orderBy('tgl_keluar')
            ->get();

        $menungguKonfirmasi = Booking::where('status', 'pending')->count();

        // Jumlah kamar terisi per tipe kamar
        $kamar = Room::withCount([
            'bookings as terisi' => fn ($q) => $q->where('status', 'checked_in'),
        ])->orderBy('harga_per_hari')->get();

        $totalKuota = $kamar->sum('kuota');
        $totalTerisi = $kamar->sum('terisi');

        return view('admin.dashboard', compact(
            'bookingHariIni',
            'sedangMenginap',
            'menungguKonfirmasi',
            'kamar',
            'totalKuota',
            'totalTerisi',
        ));
    }
}