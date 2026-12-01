<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default (wajib ada di lokal & Hostinger)
        User::firstOrCreate(
            ['email' => 'admin@bps.local'],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Pengaturan Kop Perusahaan Awal (1 baris, nanti diedit mandiri oleh klien)
        CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'UD. BINTANG PUTRA SELATAN',
                'address' => '-',
                'phone' => '-',
                'npwp' => null,
                'footer_note' => 'Barang yang sudah dibeli tidak dapat ditukar kecuali rusak sesuai kesepakatan.',
            ]
        );

        // 3. Data Dummy hanya otomatis masuk di lokal, aman saat deploy ke production
        if (app()->isLocal()) {
            $this->call(DummyDataSeeder::class);
        }
    }
}