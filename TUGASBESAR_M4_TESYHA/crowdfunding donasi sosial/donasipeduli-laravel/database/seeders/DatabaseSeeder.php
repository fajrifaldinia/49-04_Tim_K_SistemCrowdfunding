<?php

namespace Database\Seeders;

use App\Models\Rekening;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Rekening::exists()) return;

        Rekening::insert([
            ['nama_bank' => 'BCA', 'jenis_pembayaran' => 'Bank', 'nomor_rekening' => '1234567890', 'pemilik' => 'Yayasan Donasi Peduli', 'logo' => 'BCA', 'status' => 'Aktif', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bank' => 'BRI', 'jenis_pembayaran' => 'Bank', 'nomor_rekening' => '0987654321', 'pemilik' => 'Yayasan Donasi Peduli', 'logo' => 'BRI', 'status' => 'Aktif', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bank' => 'DANA', 'jenis_pembayaran' => 'E-Wallet', 'nomor_rekening' => '081234567890', 'pemilik' => 'Donasi Peduli', 'logo' => 'D', 'status' => 'Aktif', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
