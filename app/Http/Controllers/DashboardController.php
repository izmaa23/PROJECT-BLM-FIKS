<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Divisi;
use App\Models\Penempatan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total mahasiswa (peserta dengan jenis mahasiswa)
        $totalMahasiswa = Peserta::where('jenis_peserta', 'mahasiswa')->count();

        // Mahasiswa aktif (yang punya penempatan)
        $totalAktif = Peserta::whereHas('penempatan')->count();

        // Data mahasiswa terbaru dengan relasi lengkap
        $mahasiswaTerbaru = Peserta::with([
            'user',
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user'
        ])->latest()->take(6)->get();

        // Data divisi dengan jumlah mahasiswa
        $divisis = Divisi::withCount(['penempatans'])->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalAktif',
            'mahasiswaTerbaru',
            'divisis'
        ));
    }
}