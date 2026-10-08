<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // ==========================================
    // UNTUK PESERTA — Lihat & Isi absensi sendiri
    // ==========================================
    public function indexPeserta()
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        $absensis = Absensi::where('peserta_id', $peserta->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Cek sudah absen hari ini atau belum
        $sudahAbsenHariIni = Absensi::where('peserta_id', $peserta->id)
            ->where('tanggal', Carbon::today()->toDateString())
            ->exists();

        return view('peserta.absensi', compact('absensis', 'peserta', 'sudahAbsenHariIni'));
    }

    // ==========================================
    // PESERTA — Simpan absensi baru
    // ==========================================
    public function storePeserta(Request $request)
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        if (!$peserta) {
            return back()->with('error', 'Data peserta tidak ditemukan');
        }

        $request->validate([
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Cek sudah absen hari ini atau belum
        $exists = Absensi::where('peserta_id', $peserta->id)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengisi absensi untuk tanggal ini');
        }

        Absensi::create([
            'peserta_id' => $peserta->id,
            'tanggal'    => $request->tanggal,
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/peserta/absensi')->with('success', 'Absensi berhasil disimpan!');
    }

    // ==========================================
    // UNTUK ADMIN — Lihat semua absensi
    // ==========================================
    public function indexAdmin()
    {
        $absensis = Absensi::with('peserta.user')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.data_absensi', compact('absensis'));
    }

    // ==========================================
    // UNTUK MENTOR — Lihat absensi mahasiswa bimbingan
    // ==========================================
    public function indexMentor()
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        // Ambil peserta_id dari penempatan yang dibimbing
        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');

        $absensis = Absensi::with('peserta.user')
            ->whereIn('peserta_id', $pesertaIds)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mentor.absensi', compact('absensis', 'mentor'));
    }
}