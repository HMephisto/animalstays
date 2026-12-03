<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'nama' => 'Regular',
                'slug' => 'regular',
                'deskripsi' => 'Kamar standar yang nyaman dengan AC dan CCTV ruangan.',
                'harga_per_hari' => 95000,
                'kuota' => 10,
                'fasilitas' => [
                    'Premium Cabinet', 'Personal Litter Box', '3 Meals/a day',
                    '1 Nutri Gel Plus / a day', 'Free Snack', 'Morning Sunbathing',
                    'Playtime', 'Room CCTV', 'AC',
                ],
            ],
            [
                'nama' => 'Deluxe',
                'slug' => 'deluxe',
                'deskripsi' => 'Kamar dengan CCTV pribadi agar pemilik bisa memantau kucing kapan saja.',
                'harga_per_hari' => 115000,
                'kuota' => 6,
                'fasilitas' => [
                    'Premium Cabinet', 'Personal Litter Box', '3 Meals/a day',
                    '1 Nutri Gel Plus / a day', 'Free Snack', 'Morning Sunbathing',
                    'Playtime', 'AC', 'Personal CCTV',
                ],
            ],
            [
                'nama' => 'VVIC',
                'slug' => 'vvic',
                'deskripsi' => 'Kamar paling mewah dengan cat condo pribadi.',
                'harga_per_hari' => 130000,
                'kuota' => 4,
                'fasilitas' => [
                    'Luxury Room', 'Personal Litter Box', '3 Meals/a day',
                    '1 Nutri Gel Plus / a day', 'Free Snack', 'Morning Sunbathing',
                    'Playtime', 'AC', 'Personal CCTV', 'Personal Cat Condo',
                ],
            ],
        ];

        foreach ($rooms as $data) {
            Room::updateOrCreate(['slug' => $data['slug']], $data + ['aktif' => true]);
        }
    }
}