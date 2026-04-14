<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LevelController extends Controller
{
    public function index()
    {
        // UPDATE DATA
        $row = DB::update('update m_level set level_nama = ? where level_kode = ?', 
                          ['Customer', 'Cus']);
        
        return 'Update data berhasil. Jumlah data yang diupdate: ' . $row . ' baris';
    }
}