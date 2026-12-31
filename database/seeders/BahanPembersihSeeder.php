<?php

namespace Database\Seeders;

use App\Models\BahanPembersih;
use Illuminate\Database\Seeder;

class BahanPembersihSeeder extends Seeder
{
    /**
     * Isi data contoh untuk tabel bahan_pembersihs.
     */
    public function run(): void
    {
        $items = [
            [
                'nama_bahan'   => 'Deterjen Cair Konsentrat',
                'jenis'        => 'deterjen',
                'stok'         => 25.50,
                'satuan'       => 'liter',
                'stok_minimum' => 5.00,
                'harga_satuan' => 18000,
                'catatan'      => 'Untuk cucian reguler mesin cuci bukaan depan',
            ],
            [
                'nama_bahan'   => 'Pelembut Pakaian Floral',
                'jenis'        => 'pelembut',
                'stok'         => 12.00,
                'satuan'       => 'liter',
                'stok_minimum' => 4.00,
                'harga_satuan' => 22000,
                'catatan'      => 'Digunakan saat proses pembilasan akhir',
            ],
            [
                'nama_bahan'   => 'Pewangi Laundry Sakura',
                'jenis'        => 'pewangi',
                'stok'         => 3.50,
                'satuan'       => 'liter',
                'stok_minimum' => 5.00,
                'harga_satuan' => 35000,
                'catatan'      => 'Disemprotkan saat proses setrika dan packing',
            ],
            [
                'nama_bahan'   => 'Pemutih Pakaian Putih',
                'jenis'        => 'pemutih',
                'stok'         => 6.00,
                'satuan'       => 'botol',
                'stok_minimum' => 2.00,
                'harga_satuan' => 15000,
                'catatan'      => 'Khusus pakaian putih dengan noda membandel',
            ],
            [
                'nama_bahan'   => 'Bubuk Penghilang Noda',
                'jenis'        => 'lainnya',
                'stok'         => 4.00,
                'satuan'       => 'kg',
                'stok_minimum' => 2.00,
                'harga_satuan' => 45000,
                'catatan'      => 'Untuk perendaman noda minyak dan tinta',
            ],
        ];

        foreach ($items as $item) {
            BahanPembersih::firstOrCreate(
                ['nama_bahan' => $item['nama_bahan']],
                $item,
            );
        }
    }
}
