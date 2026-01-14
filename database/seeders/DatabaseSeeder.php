<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Futsal',
            'email' => 'admin@futsal.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_telepon' => '081234567890'
        ]);

        // Pelanggan contoh
        User::create([
            'name' => 'John Doe',
            'email' => 'pelanggan@futsal.com',
            'password' => Hash::make('pelanggan123'),
            'role' => 'pelanggan',
            'no_telepon' => '081234567891'
        ]);

        // Lapangan contoh
        Lapangan::create([
            'nama_lapangan' => 'Lapangan A',
            'tipe' => 'Vinyl',
            'harga_per_jam' => 150000,
            'deskripsi' => 'Lapangan futsal vinyl berkualitas dengan pencahayaan LED',
            'status' => 'tersedia'
        ]);

        Lapangan::create([
            'nama_lapangan' => 'Lapangan B',
            'tipe' => 'Rumput Sintetis',
            'harga_per_jam' => 200000,
            'deskripsi' => 'Lapangan futsal rumput sintetis premium',
            'status' => 'tersedia'
        ]);
    }
}
