<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenilaianController extends Controller
{
    // ==========================================
    // MENTOR — List mahasiswa bimbingan + status penilaian
    // ==========================================
    public function indexMentor()
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $penempatans = Penempatan::with(['peserta.user', 'peserta.penilaian'])
            ->where('mentor_id', $mentor->id)
            ->get();

        return view('mentor.penilaian', compact('penempatans', 'mentor'));
    }

    // ==========================================
    // MENTOR — Simpan / Update penilaian
    // ==========================================
    public function storeMentor(Request $request)
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return back()->with('error', 'Data mentor tidak ditemukan');
        }

        $request->validate([
            'peserta_id'     => 'required|exists:peserta,id',
            'kedisiplinan'   => 'required|numeric|min:0|max:100',
            'tanggung_jawab' => 'required|numeric|min:0|max:100',
            'kerjasama'      => 'required|numeric|min:0|max:100',
            'hasil_kerja'    => 'required|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:500',
        ]);

        $nilaiAkhir = (
            $request->kedisiplinan +
            $request->tanggung_jawab +
            $request->kerjasama +
            $request->hasil_kerja
        ) / 4;

        $existing = Penilaian::where('peserta_id', $request->peserta_id)
            ->where('mentor_id', $mentor->id)
            ->first();

        if ($existing) {
            $existing->update([
                'kedisiplinan'      => $request->kedisiplinan,
                'tanggung_jawab'    => $request->tanggung_jawab,
                'kerjasama'         => $request->kerjasama,
                'hasil_kerja'       => $request->hasil_kerja,
                'nilai_akhir'       => $nilaiAkhir,
                'catatan'           => $request->catatan,
                'tanggal_penilaian' => Carbon::today()->toDateString(),
            ]);
            $msg = 'Penilaian berhasil diupdate!';
        } else {
            Penilaian::create([
                'peserta_id'        => $request->peserta_id,
                'mentor_id'         => $mentor->id,
                'kedisiplinan'      => $request->kedisiplinan,
                'tanggung_jawab'    => $request->tanggung_jawab,
                'kerjasama'         => $request->kerjasama,
                'hasil_kerja'       => $request->hasil_kerja,
                'nilai_akhir'       => $nilaiAkhir,
                'catatan'           => $request->catatan,
                'tanggal_penilaian' => Carbon::today()->toDateString(),
            ]);
            $msg = 'Penilaian berhasil disimpan!';
        }

        return redirect('/mentor/penilaian')->with('success', $msg);
    }

    // ==========================================
    // PESERTA — Lihat nilai sendiri
    // ==========================================
    public function indexPeserta()
    {
        $userId = session('user_id');
        $peserta = Peserta::with('penilaian.mentor.user')
            ->where('user_id', $userId)
            ->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        $penilaian = $peserta->penilaian;

        return view('peserta.penilaian', compact('peserta', 'penilaian'));
    }

    // ==========================================
    // ADMIN — Lihat semua penilaian
    // ==========================================
    public function indexAdmin()
    {
        $penilaians = Penilaian::with(['peserta.user', 'mentor.user'])
            ->orderBy('tanggal_penilaian', 'desc')
            ->get();

        return view('admin.data_penilaian', compact('penilaians'));
    }
}