<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'supplier_id' => 1,
                'supplier_kode' => 'SPL001',
                'supplier_nama' => 'PT Elektronik Jaya',
                'supplier_alamat' => 'Jl. Merdeka No. 1, Jakarta'
            ],
            [
                'supplier_id' => 2,
                'supplier_kode' => 'SPL002',
                'supplier_nama' => 'CV Makanan Enak',
                'supplier_alamat' => 'Jl. Sudirman No. 10, Bandung'
            ],
            [
                'supplier_id' => 3,
                'supplier_kode' => 'SPL003',
                'supplier_nama' => 'UD Buku Murah',
                'supplier_alamat' => 'Jl. Ahmad Yani No. 25, Surabaya'
            ],
        ];
        
        DB::table('m_supplier')->insert($data);
    }
}