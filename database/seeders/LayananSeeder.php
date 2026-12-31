<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_layanan' => 'Cuci Komplit Reguler', 'tarif' => 7000,  'satuan' => 'kg',  'estimasi_hari' => 2, 'deskripsi' => 'Cuci, kering, dan setrika', 'is_aktif' => true],
            ['nama_layanan' => 'Cuci Kering',          'tarif' => 5000,  'satuan' => 'kg',  'estimasi_hari' => 1, 'deskripsi' => 'Cuci dan kering tanpa setrika', 'is_aktif' => true],
            ['nama_layanan' => 'Setrika Saja',         'tarif' => 4000,  'satuan' => 'kg',  'estimasi_hari' => 1, 'deskripsi' => null, 'is_aktif' => true],
            ['nama_layanan' => 'Cuci Satuan Jas',      'tarif' => 25000, 'satuan' => 'pcs', 'estimasi_hari' => 3, 'deskripsi' => 'Jas dan pakaian formal', 'is_aktif' => true],
            ['nama_layanan' => 'Cuci Bedcover',        'tarif' => 30000, 'satuan' => 'pcs', 'estimasi_hari' => 3, 'deskripsi' => null, 'is_aktif' => true],
        ];

        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}