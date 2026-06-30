<?php
// database/seeders/LayananSeeder.php
// SOAL 02: seeder data awal layanan laundry

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'nama_layanan'   => 'Cuci Kiloan Biasa',
                'kategori'       => 'cuci',
                'harga_per_kg'   => 5000,
                'harga_satuan'   => null,
                'satuan'         => 'kg',
                'estimasi_hari'  => 3,
                'keterangan'     => 'Cuci tanpa setrika, cocok untuk pakaian sehari-hari',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Cuci + Setrika Kiloan',
                'kategori'       => 'cuci_setrika',
                'harga_per_kg'   => 7000,
                'harga_satuan'   => null,
                'satuan'         => 'kg',
                'estimasi_hari'  => 3,
                'keterangan'     => 'Cuci bersih lalu disetrika rapi',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Setrika Saja',
                'kategori'       => 'setrika',
                'harga_per_kg'   => 4000,
                'harga_satuan'   => null,
                'satuan'         => 'kg',
                'estimasi_hari'  => 1,
                'keterangan'     => 'Khusus setrika untuk pakaian yang sudah dicuci',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Cuci Express (6 Jam)',
                'kategori'       => 'cuci_setrika',
                'harga_per_kg'   => 12000,
                'harga_satuan'   => null,
                'satuan'         => 'kg',
                'estimasi_hari'  => 0,
                'keterangan'     => 'Selesai dalam 6 jam, cuci + setrika',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Cuci Sepatu',
                'kategori'       => 'cuci',
                'harga_per_kg'   => null,
                'harga_satuan'   => 25000,
                'satuan'         => 'pcs',
                'estimasi_hari'  => 2,
                'keterangan'     => 'Cuci sepatu bersih per pasang',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Cuci Selimut / Bed Cover',
                'kategori'       => 'cuci',
                'harga_per_kg'   => null,
                'harga_satuan'   => 20000,
                'satuan'         => 'pcs',
                'estimasi_hari'  => 3,
                'keterangan'     => 'Cuci selimut atau bed cover per lembar',
                'tersedia'       => true,
            ],
            [
                'nama_layanan'   => 'Dry Cleaning Jas / Gaun',
                'kategori'       => 'dry_clean',
                'harga_per_kg'   => null,
                'harga_satuan'   => 50000,
                'satuan'         => 'pcs',
                'estimasi_hari'  => 4,
                'keterangan'     => 'Dry cleaning untuk pakaian formal atau sensitif',
                'tersedia'       => true,
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::create($layanan);
        }
    }
}
