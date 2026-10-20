<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Divisi;
use App\Models\Tugas;
use App\Models\Kegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua peserta (mahasiswa + siswa)
        $totalMahasiswa = Peserta::count();
        
        // Aktif = punya penempatan & belum selesai PKL
        $totalAktif = Peserta::whereHas('penempatan')
            ->whereDoesntHave('penyelesaianPkl')
            ->count();
        
        // Selesai = sudah punya penyelesaian PKL
        $totalSelesai = Peserta::whereHas('penyelesaianPkl')->count();
        
        // Tugas Selesai
        $tugasSelesai = Tugas::where('status', 'selesai')->count();
        
        // Jurnal Tervalidasi
        $jurnalTervalidasi = Kegiatan::where('status_verifikasi', 'disetujui')->count();

        // Mahasiswa terbaru
        // 'penyelesaianPkl' SUDAH DITAMBAHKAN DI SINI
        $mahasiswaTerbaru = Peserta::with([
            'user',
            'penyelesaianPkl', 
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user'
        ])->latest()->take(6)->get();

        // Data divisi untuk chart
        $divisis = Divisi::withCount('penempatans')->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalAktif',
            'totalSelesai',
            'tugasSelesai',
            'jurnalTervalidasi',
            'mahasiswaTerbaru',
            'divisis'
        ));
    }
}