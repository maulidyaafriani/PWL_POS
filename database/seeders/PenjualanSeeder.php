<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        $penjualan = [];
        for ($i = 1; $i <= 10; $i++) {
            $penjualan[] = [
                'penjualan_kode' => 'TRX' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'pembeli' => 'Pembeli ' . $i,
                'penjualan_tanggal' => now(),
                'user_id' => 1,
                'created_at' => now(),
            ];
        }
        DB::table('t_penjualan')->insert($penjualan);
    }
}