<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Supplier 1 - Elektronik (kategori_id = 1)
            ['barang_id' => 1, 'kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'TV001', 'barang_nama' => 'Televisi 32 inch', 'harga_beli' => 2000000, 'harga_jual' => 2500000],
            ['barang_id' => 2, 'kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'KUL001', 'barang_nama' => 'Kulkas 2 Pintu', 'harga_beli' => 3000000, 'harga_jual' => 3500000],
            ['barang_id' => 3, 'kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'AC001', 'barang_nama' => 'AC 1 PK', 'harga_beli' => 2500000, 'harga_jual' => 3000000],
            ['barang_id' => 4, 'kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'MES001', 'barang_nama' => 'Mesin Cuci', 'harga_beli' => 2200000, 'harga_jual' => 2700000],
            ['barang_id' => 5, 'kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'KIP001', 'barang_nama' => 'Kipas Angin', 'harga_beli' => 300000, 'harga_jual' => 400000],
            
            // Supplier 2 - Food & Beverage (kategori_id = 2)
            ['barang_id' => 6, 'kategori_id' => 2, 'supplier_id' => 2, 'barang_kode' => 'MIE001', 'barang_nama' => 'Mie Instan', 'harga_beli' => 2500, 'harga_jual' => 3000],
            ['barang_id' => 7, 'kategori_id' => 2, 'supplier_id' => 2, 'barang_kode' => 'KOP001', 'barang_nama' => 'Kopi Sachet', 'harga_beli' => 1500, 'harga_jual' => 2000],
            ['barang_id' => 8, 'kategori_id' => 2, 'supplier_id' => 2, 'barang_kode' => 'TEH001', 'barang_nama' => 'Teh Celup', 'harga_beli' => 1000, 'harga_jual' => 1500],
            ['barang_id' => 9, 'kategori_id' => 2, 'supplier_id' => 2, 'barang_kode' => 'BIS001', 'barang_nama' => 'Biskuit', 'harga_beli' => 5000, 'harga_jual' => 6500],
            ['barang_id' => 10, 'kategori_id' => 2, 'supplier_id' => 2, 'barang_kode' => 'SUS001', 'barang_nama' => 'Susu Kotak', 'harga_beli' => 4000, 'harga_jual' => 5500],
            
            // Supplier 3 - Buku (kategori_id = 3)
            ['barang_id' => 11, 'kategori_id' => 3, 'supplier_id' => 3, 'barang_kode' => 'BKU001', 'barang_nama' => 'Buku Tulis', 'harga_beli' => 3000, 'harga_jual' => 4000],
            ['barang_id' => 12, 'kategori_id' => 3, 'supplier_id' => 3, 'barang_kode' => 'BKU002', 'barang_nama' => 'Buku Gambar', 'harga_beli' => 5000, 'harga_jual' => 6500],
            ['barang_id' => 13, 'kategori_id' => 3, 'supplier_id' => 3, 'barang_kode' => 'PUL001', 'barang_nama' => 'Pulpen', 'harga_beli' => 2000, 'harga_jual' => 3000],
            ['barang_id' => 14, 'kategori_id' => 3, 'supplier_id' => 3, 'barang_kode' => 'PEN001', 'barang_nama' => 'Pensil', 'harga_beli' => 1500, 'harga_jual' => 2500],
            ['barang_id' => 15, 'kategori_id' => 3, 'supplier_id' => 3, 'barang_kode' => 'PEN002', 'barang_nama' => 'Penghapus', 'harga_beli' => 1000, 'harga_jual' => 1500],
        ];
        
        DB::table('m_barang')->insert($data);
    }
}