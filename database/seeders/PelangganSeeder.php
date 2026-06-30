<?php
// database/seeders/PelangganSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggans = [
            ['nama' => 'Budi Santoso',    'nomor_hp' => '081234567890', 'email' => 'budi@email.com',   'alamat' => 'Jl. Merdeka No. 1, Ungaran',      'jenis_kelamin' => 'L', 'tanggal_bergabung' => '2024-01-05'],
            ['nama' => 'Siti Rahayu',     'nomor_hp' => '082345678901', 'email' => 'siti@email.com',   'alamat' => 'Jl. Pahlawan No. 12, Semarang',   'jenis_kelamin' => 'P', 'tanggal_bergabung' => '2024-01-10'],
            ['nama' => 'Agus Wijaya',     'nomor_hp' => '083456789012', 'email' => null,               'alamat' => 'Jl. Diponegoro No. 5, Ungaran',   'jenis_kelamin' => 'L', 'tanggal_bergabung' => '2024-02-01'],
            ['nama' => 'Dewi Lestari',    'nomor_hp' => '084567890123', 'email' => 'dewi@email.com',   'alamat' => 'Jl. Sudirman No. 8, Ambarawa',    'jenis_kelamin' => 'P', 'tanggal_bergabung' => '2024-02-15'],
            ['nama' => 'Eko Prasetyo',    'nomor_hp' => '085678901234', 'email' => null,               'alamat' => 'Jl. Ahmad Yani No. 3, Ungaran',   'jenis_kelamin' => 'L', 'tanggal_bergabung' => '2024-03-01'],
        ];

        foreach ($pelanggans as $data) {
            Pelanggan::create($data);
        }
    }
}
