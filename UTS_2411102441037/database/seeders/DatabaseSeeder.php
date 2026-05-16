<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Admin Prodi', 'email' => 'admin@umkt.ac.id', 'password' => Hash::make('password'), 'role' => 'admin'],
            ['name' => 'Dosen Pembimbing', 'email' => 'dosen@umkt.ac.id', 'password' => Hash::make('password'), 'role' => 'dosen'],
            ['name' => 'Mahasiswa Magang', 'email' => 'mahasiswa@umkt.ac.id', 'password' => Hash::make('password'), 'role' => 'mahasiswa'],
            ['name' => 'Perusahaan Mitra', 'email' => 'mitra@umkt.ac.id', 'password' => Hash::make('password'), 'role' => 'perusahaan'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        Company::updateOrCreate(
            ['email' => 'hr@mitra.com'],
            [
                'name' => 'PT Mitra Karya',
                'contact_person' => 'Bapak Arif',
                'phone' => '081234567890',
                'sector' => 'Teknologi',
                'address' => 'Jalan Mawar No. 10, Samarinda',
            ]
        );
    }
}
