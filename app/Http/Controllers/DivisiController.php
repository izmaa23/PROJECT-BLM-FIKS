<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Subbagian;
use App\Models\Penempatan;

class DivisiController extends Controller
{
    public function index()
    {
        $divisis = Divisi::withCount('penempatans')->get();
        $subbagians = Subbagian::withCount('penempatans')->get();
        
        // Total mahasiswa unik yang ditempatkan (dari tabel penempatan)
        $totalMahasiswa = Penempatan::count();

        return view('admin.data_divisi', compact('divisis', 'subbagians', 'totalMahasiswa'));
    }
}