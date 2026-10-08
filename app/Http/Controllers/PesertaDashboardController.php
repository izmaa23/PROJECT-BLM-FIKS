<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Penempatan;

class PesertaDashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        
        // Tambah eager loading penyelesaianPkl
        $peserta = Peserta::with(['user', 'penyelesaianPkl'])
            ->where('user_id', $userId)
            ->first();

        $penempatan = null;
        if ($peserta) {
            $penempatan = Penempatan::with(['divisi', 'subbagian', 'mentor.user'])
                ->where('peserta_id', $peserta->id)
                ->first();
        }

        return view('peserta.dashboard', compact('peserta', 'penempatan'));
    }
}