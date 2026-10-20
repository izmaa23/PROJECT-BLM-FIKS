<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Penempatan;
use App\Models\Kegiatan;
use App\Models\Absensi;

class PesertaDashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        
        $peserta = Peserta::with(['user', 'penyelesaianPkl'])
            ->where('user_id', $userId)
            ->first();

        $penempatan = null;
        $totalJurnal = 0;
        $jurnalTervalidasi = 0;
        $totalHadir = 0;
        $tugasSelesai = 0;

        if ($peserta) {
            $penempatan = Penempatan::with(['divisi', 'subbagian', 'mentor.user'])
                ->where('peserta_id', $peserta->id)
                ->first();

            // Jurnal — tabel 'kegiatan' pakai kolom 'id_peserta'
            $totalJurnal = Kegiatan::where('id_peserta', $peserta->id)->count();

            $jurnalTervalidasi = Kegiatan::where('id_peserta', $peserta->id)
                ->where('status_verifikasi', 'disetujui')
                ->count();

            // Kehadiran — tabel 'absensi' pakai kolom 'peserta_id'
            $totalHadir = Absensi::where('peserta_id', $peserta->id)
                ->where('status', 'hadir')
                ->count();

            // Tugas — TABEL BELUM ADA DI DATABASE
            // Sementara di-set 0 dulu. Aktifkan kembali jika tabel 'tugas' sudah dibuat.
            // $tugasSelesai = \App\Models\Tugas::where('peserta_id', $peserta->id)
            //     ->where('status', 'selesai')
            //     ->count();
            $tugasSelesai = 0;
        }

        return view('peserta.dashboard', compact(
            'peserta',
            'penempatan',
            'totalJurnal',
            'jurnalTervalidasi',
            'totalHadir',
            'tugasSelesai'
        ));
    }
}