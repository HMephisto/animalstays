<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Pet;
use App\Models\Room;
use Illuminate\Database\Seeder;

// Data contoh untuk mencoba halaman admin. Jalankan manual:
// php artisan db:seed --class=BookingSeeder
class BookingSeeder extends Seeder
{
    public function run(): void
    {
        if (Booking::exists()) {
            $this->command?->warn('Tabel bookings sudah berisi data, seeder dilewati.');

            return;
        }

        // [hewan, slug kamar, status, hari masuk dari hari ini, hari keluar dari hari ini]
        $contoh = [
            ['Mimi', 'deluxe', 'pending', 10, 13],      // batal sekarang: refund 75%
            ['Luna', 'regular', 'confirmed', 3, 6],     // batal sekarang: refund 50%
            ['Oyen', 'deluxe', 'confirmed', 1, 3],      // batal sekarang: tanpa refund
            ['Bruno', 'deluxe', 'confirmed', 0, 2],     // check-in hari ini (muncul di dashboard)
            ['Oyen', 'vvic', 'checked_in', -1, 2],      // sedang menginap
            ['Bruno', 'regular', 'completed', -9, -6],  // sudah selesai
            ['Mimi', 'regular', 'cancelled', 20, 22],   // sudah dibatalkan
        ];

        foreach ($contoh as [$namaHewan, $slugKamar, $status, $masuk, $keluar]) {
            $pet = Pet::where('nama', $namaHewan)->firstOrFail();
            $room = Room::where('slug', $slugKamar)->firstOrFail();

            $tglMasuk = today()->addDays($masuk);
            $tglKeluar = today()->addDays($keluar);

            $booking = Booking::create([
                'user_id' => $pet->user_id,
                'pet_id' => $pet->id,
                'room_id' => $room->id,
                'tgl_masuk' => $tglMasuk,
                'tgl_keluar' => $tglKeluar,
                'total_harga' => $room->hitungTotal($tglMasuk, $tglKeluar),
                'status' => $status,
            ]);

            if ($status === 'cancelled') {
                $booking->update([
                    'refund_persen' => $booking->persenRefund(),
                    'jumlah_refund' => $booking->jumlahRefund(),
                    'dibatalkan_pada' => now(),
                ]);
            }
        }
    }
}