<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanDetailSeeder extends Seeder
{
    public function run()
    {
        $detail = [];
        for ($penjualan_id = 1; $penjualan_id <= 10; $penjualan_id++) {
            for ($j = 1; $j <= 3; $j++) {
                $detail[] = [
                    'penjualan_id' => $penjualan_id,
                    'barang_id' => rand(1, 15),
                    'harga' => rand(60000, 150000),
                    'jumlah' => rand(1, 5),
                    'created_at' => now(),
                ];
            }
        }
        DB::table('t_penjualan_detail')->insert($detail);
    }
}