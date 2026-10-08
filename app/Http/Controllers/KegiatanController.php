<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    // ==========================================
    // PESERTA — Lihat & isi jurnal sendiri
    // ==========================================
    public function indexPeserta()
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        $kegiatans = Kegiatan::where('id_peserta', $peserta->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('peserta.jurnal', compact('kegiatans', 'peserta'));
    }

    // ==========================================
    // PESERTA — Simpan jurnal baru
    // ==========================================
    public function storePeserta(Request $request)
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        if (!$peserta) {
            return back()->with('error', 'Data peserta tidak ditemukan');
        }

        $request->validate([
            'tanggal'  => 'required|date',
            'kegiatan' => 'required|string|max:1000',
            'hasil'    => 'nullable|string|max:1000',
        ]);

        Kegiatan::create([
            'id_peserta'         => $peserta->id,
            'tanggal'            => $request->tanggal,
            'kegiatan'           => $request->kegiatan,
            'hasil'              => $request->hasil,
            'status_verifikasi'  => 'menunggu',
        ]);

        return redirect('/peserta/jurnal')->with('success', 'Jurnal berhasil disimpan! Menunggu validasi mentor.');
    }

    // ==========================================
    // PESERTA — Hapus jurnal sendiri (kalau masih menunggu)
    // ==========================================
    public function destroyPeserta($id)
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_peserta', $peserta->id)
            ->firstOrFail();

        if ($kegiatan->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Jurnal yang sudah divalidasi tidak bisa dihapus');
        }

        $kegiatan->delete();
        return redirect('/peserta/jurnal')->with('success', 'Jurnal berhasil dihapus');
    }

    // ==========================================
    // MENTOR — Lihat jurnal mahasiswa bimbingan
    // ==========================================
    public function indexMentor()
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');

        $kegiatans = Kegiatan::with('peserta.user')
            ->whereIn('id_peserta', $pesertaIds)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mentor.jurnal', compact('kegiatans', 'mentor'));
    }

    // ==========================================
    // MENTOR — Validasi jurnal
    // ==========================================
    public function validasi(Request $request, $id)
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return back()->with('error', 'Data mentor tidak ditemukan');
        }

        $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak',
            'catatan_mentor'    => 'nullable|string|max:500',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);

        // Cek jurnal ini beneran bimbingan mentor ini
        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');
        if (!$pesertaIds->contains($kegiatan->id_peserta)) {
            return back()->with('error', 'Anda tidak berhak memvalidasi jurnal ini');
        }

        $kegiatan->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_mentor'    => $request->catatan_mentor,
        ]);

        return back()->with('success', 'Jurnal berhasil divalidasi!');
    }

    // ==========================================
    // ADMIN — Lihat semua jurnal
    // ==========================================
    public function indexAdmin()
    {
        $kegiatans = Kegiatan::with('peserta.user')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.data_jurnal', compact('kegiatans'));
    }
}