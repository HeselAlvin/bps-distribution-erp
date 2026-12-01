<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Marketing;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Contoh Master Marketing
        $marketing1 = Marketing::firstOrCreate(
            ['name' => 'Budi Santoso'],
            [
                'phone' => '081234567890',
                'default_commission_percent' => 2.50,
                'is_active' => true,
            ]
        );

        $marketing2 = Marketing::firstOrCreate(
            ['name' => 'Andi Wijaya'],
            [
                'phone' => '081298765432',
                'default_commission_percent' => 2.00,
                'is_active' => true,
            ]
        );

        // 2. Contoh Master Pelanggan (beda tier harga)
        Customer::firstOrCreate(
            ['name' => 'CV. Maju Jaya Distributor'],
            [
                'address' => 'Jl. Raya Industri No. 12',
                'phone' => '085611223344',
                'marketing_id' => $marketing1->id,
                'price_tier' => 'distributor',
            ]
        );

        Customer::firstOrCreate(
            ['name' => 'Toko Berkah Agen'],
            [
                'address' => 'Jl. Pasar Baru Blok A2',
                'phone' => '085655667788',
                'marketing_id' => $marketing1->id,
                'price_tier' => 'agen',
            ]
        );

        Customer::firstOrCreate(
            ['name' => 'Lapak Bu Siti'],
            [
                'address' => 'Pasar Induk Los C4',
                'phone' => '085699887766',
                'marketing_id' => $marketing2->id,
                'price_tier' => 'lapak_pasar',
            ]
        );

        // 3. Contoh Master Barang (5 tier harga + konversi satuan)
        Product::firstOrCreate(
            ['code' => 'BRG-001'],
            [
                'name' => 'Produk Contoh A',
                'description' => '(Isi 50 Butir/Pack) (Isi 10 Pack/Ball)',
                'unit_ball' => 'BALL',
                'unit_pack' => 'PACK',
                'unit_pcs' => 'PCS',
                'pack_per_ball' => 10,
                'pcs_per_pack' => 50,
                'stock_in_ball' => 150.0000,
                'price_distributor' => 162500,
                'price_agen' => 165000,
                'price_retail' => 168000,
                'price_lapak_pasar' => 170000,
                'price_khusus' => 160000,
            ]
        );

        // 4. Contoh Master Pabrik / Supplier
        Supplier::firstOrCreate(
            ['name' => 'PT. Pabrik Utama Nusantara'],
            [
                'address' => 'Kawasan Industri Blok K-10',
                'phone' => '024-7654321',
                'notes' => 'Tempo pembayaran standar 30 hari',
            ]
        );
    }
}