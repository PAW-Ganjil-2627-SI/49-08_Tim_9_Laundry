<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mesins')->insert([
            [
                'nama_mesin' => 'Mesin Cuci Samsung 10kg',
                'jenis' => 'mesin_cuci',
                'kapasitas_kg' => 10,
                'status' => 'tersedia',
                'perawatan_terakhir' => '2026-12-01',
                'catatan' => 'Kondisi baik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mesin' => 'Mesin Cuci LG 8kg',
                'jenis' => 'mesin_cuci',
                'kapasitas_kg' => 8,
                'status' => 'digunakan',
                'perawatan_terakhir' => '2026-12-05',
                'catatan' => 'Digunakan untuk laundry harian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mesin' => 'Mesin Pengering Electrolux',
                'jenis' => 'pengering',
                'kapasitas_kg' => 9,
                'status' => 'tersedia',
                'perawatan_terakhir' => '2026-12-10',
                'catatan' => 'Siap digunakan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mesin' => 'Mesin Cuci Sharp 7kg',
                'jenis' => 'mesin_cuci',
                'kapasitas_kg' => 7,
                'status' => 'perawatan',
                'perawatan_terakhir' => '2026-12-15',
                'catatan' => 'Sedang dalam pemeriksaan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mesin' => 'Mesin Pengering LG 12kg',
                'jenis' => 'pengering',
                'kapasitas_kg' => 12,
                'status' => 'tersedia',
                'perawatan_terakhir' => '2026-12-20',
                'catatan' => 'Kondisi baik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}