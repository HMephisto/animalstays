<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrNew(['email' => 'admin@animalstays.test']);
        $admin->forceFill([
            'name' => 'Admin AnimalStays',
            'no_hp' => '081200000000',
            'password' => 'password',
            'role' => 'admin',
        ])->save();

        // Customer contoh beserta hewannya
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.test',
                'no_hp' => '081311110001',
                'pets' => [
                    ['nama' => 'Mimi', 'jenis' => 'kucing', 'ras' => 'Persia', 'jenis_kelamin' => 'betina', 'berat' => 3.8],
                    ['nama' => 'Oyen', 'jenis' => 'kucing', 'ras' => 'Domestik', 'jenis_kelamin' => 'jantan', 'berat' => 4.2],
                ],
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@example.test',
                'no_hp' => '081311110002',
                'pets' => [
                    ['nama' => 'Luna', 'jenis' => 'kucing', 'ras' => 'Anggora', 'jenis_kelamin' => 'betina', 'berat' => 3.1],
                ],
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.test',
                'no_hp' => '081311110003',
                'pets' => [
                    ['nama' => 'Bruno', 'jenis' => 'anjing', 'ras' => 'Pomeranian', 'jenis_kelamin' => 'jantan', 'berat' => 4.5],
                ],
            ],
        ];

        foreach ($customers as $data) {
            $pets = $data['pets'];
            unset($data['pets']);

            $user = User::firstOrNew(['email' => $data['email']]);
            $user->forceFill($data + ['password' => 'password', 'role' => 'customer'])->save();

            foreach ($pets as $pet) {
                Pet::firstOrCreate(
                    ['user_id' => $user->id, 'nama' => $pet['nama']],
                    $pet
                );
            }
        }
    }
}