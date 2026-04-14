<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StokSeeder extends Seeder
{
    public function run()
    {
        $stok = [];
        for ($i = 1; $i <= 15; $i++) {
            $stok[] = [
                'supplier_id' => rand(1, 3),      // supplier_id antara 1-3
                'barang_id' => $i,
                'user_id' => 1,                    // asumsi user_id 1 ada
                'stok_tanggal' => now(),           // isi dengan tanggal sekarang
                'stok_jumlah' => rand(10, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('t_stok')->insert($stok);
    }
}