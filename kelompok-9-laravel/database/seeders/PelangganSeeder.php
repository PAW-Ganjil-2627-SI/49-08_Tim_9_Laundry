<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso',   'no_telepon' => '081234567890', 'alamat' => 'Jl. Melati No. 5',  'catatan_khusus' => null],
            ['nama' => 'Siti Aminah',    'no_telepon' => '081298765432', 'alamat' => 'Jl. Mawar No. 12',  'catatan_khusus' => 'Pakaian sutra, jangan pakai pemutih'],
            ['nama' => 'Rina Wulandari', 'no_telepon' => '085211223344', 'alamat' => null,                'catatan_khusus' => 'Pisahkan pakaian putih'],
        ];

        foreach ($data as $row) {
            Pelanggan::firstOrCreate(['no_telepon' => $row['no_telepon']], $row);
        }
    }
}