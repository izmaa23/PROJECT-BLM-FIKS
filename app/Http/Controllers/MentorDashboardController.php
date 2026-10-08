<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\Penempatan;

class MentorDashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        
        $mentor = Mentor::with(['user', 'divisi', 'subbagian'])
            ->where('user_id', $userId)
            ->first();

        $mahasiswaBimbingan = [];
        if ($mentor) {
            $mahasiswaBimbingan = Penempatan::with([
                'peserta.user', 
                'peserta.penyelesaianPkl',
                'divisi', 
                'subbagian'
            ])
            ->where('mentor_id', $mentor->id)
            ->get();
        }

        return view('mentor.dashboard', compact('mentor', 'mahasiswaBimbingan'));
    }

    public function mahasiswaBimbingan()
    {
        $userId = session('user_id');
        $mentor = Mentor::with(['user', 'divisi', 'subbagian'])
            ->where('user_id', $userId)
            ->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $penempatans = Penempatan::with([
            'peserta.user',
            'peserta.absensis',
            'peserta.kegiatans',
            'peserta.tugases',
            'peserta.penilaian',
            'peserta.penyelesaianPkl',
            'divisi',
            'subbagian'
        ])
        ->where('mentor_id', $mentor->id)
        ->get();

        return view('mentor.mahasiswa_bimbingan', compact('penempatans', 'mentor'));
    }
}