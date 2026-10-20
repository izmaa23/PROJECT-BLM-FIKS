<?php

namespace App\Http\Controllers;

use App\Models\PenyelesaianPkl;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenyelesaianPklController extends Controller
{
    // ==========================================
    // ADMIN — List semua peserta yang bisa diselesaikan
    // ==========================================
    public function index()
    {
        $pesertas = Peserta::with([
            'user',
            'penempatan.divisi',
            'penempatan.mentor.user',
            'penilaian.mentor.user',
            'penyelesaianPkl'
        ])
        ->whereHas('penempatan')
        ->get();

        return view('admin.penyelesaian_pkl', compact('pesertas'));
    }

    // ==========================================
    // ADMIN — Simpan / Update penyelesaian
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'peserta_id'      => 'required|exists:peserta,id',
            'tanggal_selesai' => 'required|date',
            'catatan'         => 'nullable|string|max:1000',
            'nomor_surat'     => 'nullable|string|max:100',
        ]);

        $existing = PenyelesaianPkl::where('peserta_id', $request->peserta_id)->first();

        if ($existing) {
            $existing->update([
                'tanggal_selesai' => $request->tanggal_selesai,
                'catatan'         => $request->catatan,
                'nomor_surat'     => $request->nomor_surat,
            ]);
            $msg = 'Data penyelesaian berhasil diupdate!';
        } else {
            PenyelesaianPkl::create([
                'peserta_id'      => $request->peserta_id,
                'tanggal_selesai' => $request->tanggal_selesai,
                'catatan'         => $request->catatan,
                'nomor_surat'     => $request->nomor_surat,
            ]);
            $msg = 'Peserta berhasil ditandai selesai PKL!';
        }

        // ==========================================
        // KIRIM NOTIFIKASI KE PESERTA
        // ==========================================
        $peserta = Peserta::find($request->peserta_id);

        if ($peserta && $request->nomor_surat) {
            NotificationHelper::send(
                $peserta->user_id,
                'Surat Keterangan PKL Siap',
                'Surat keterangan PKL Anda sudah siap dengan nomor surat ' . $request->nomor_surat . '. Silakan unduh di menu Surat Selesai.',
                'success',
                '/peserta/surat-selesai',
                'fa-file-lines'
            );
        }

        return redirect('/data-penyelesaian')->with('success', $msg);
    }

    // ==========================================
    // MENTOR — Tandai selesai PKL mahasiswa bimbingan
    // ==========================================
    public function storeMentor(Request $request)
    {
        $userId = session('user_id');
        $mentor = Mentor::with('user')->where('user_id', $userId)->first();

        if (!$mentor) {
            return back()->with('error', 'Data mentor tidak ditemukan');
        }

        $request->validate([
            'peserta_id'      => 'required|exists:peserta,id',
            'tanggal_selesai' => 'required|date',
            'catatan'         => 'nullable|string|max:1000',
        ]);

        // Cek peserta ini beneran bimbingan mentor ini
        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');
        if (!$pesertaIds->contains($request->peserta_id)) {
            return back()->with('error', 'Anda hanya bisa menyelesaikan mahasiswa bimbingan Anda');
        }

        $existing = PenyelesaianPkl::where('peserta_id', $request->peserta_id)->first();

        if ($existing) {
            $existing->update([
                'tanggal_selesai' => $request->tanggal_selesai,
                'catatan'         => $request->catatan,
            ]);
            return back()->with('success', 'Data penyelesaian berhasil diupdate!');
        }

        PenyelesaianPkl::create([
            'peserta_id'      => $request->peserta_id,
            'tanggal_selesai' => $request->tanggal_selesai,
            'catatan'         => $request->catatan,
            'nomor_surat'     => null,
        ]);

        // ==========================================
        // KIRIM NOTIFIKASI KE PESERTA
        // ==========================================
        $peserta = Peserta::with('user')->find($request->peserta_id);

        if ($peserta) {
            NotificationHelper::send(
                $peserta->user_id,
                'Selamat! PKL Anda Telah Selesai',
                'Mentor ' . ($mentor->user->name ?? 'Anda') . ' telah menandai PKL Anda selesai pada '
                    . Carbon::parse($request->tanggal_selesai)->isoFormat('D MMMM Y')
                    . '. Surat keterangan akan segera diproses admin.',
                'success',
                '/peserta/surat-selesai',
                'fa-flag-checkered'
            );
        }

        // ==========================================
        // KIRIM NOTIFIKASI KE SEMUA ADMIN
        // ==========================================
        NotificationHelper::sendToRole(
            'admin',
            'Mahasiswa Selesai PKL',
            ($peserta->user->name ?? 'Peserta') . ' telah diselesaikan PKL oleh mentor '
                . ($mentor->user->name ?? '-') . '. Silakan isi nomor surat.',
            'warning',
            '/data-penyelesaian',
            'fa-file-circle-check'
        );

        return back()->with('success', 'Mahasiswa berhasil ditandai selesai PKL! Nomor surat akan diisi admin.');
    }

    // ==========================================
    // ADMIN — Hapus penyelesaian
    // ==========================================
    public function destroy($id)
    {
        $data = PenyelesaianPkl::findOrFail($id);
        $data->delete();

        return redirect('/data-penyelesaian')->with('success', 'Data penyelesaian berhasil dihapus!');
    }

    // ==========================================
    // ADMIN — Preview surat
    // ==========================================
    public function surat($peserta_id)
    {
        $peserta = Peserta::with([
            'user',
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user',
            'penilaian',
            'penyelesaianPkl'
        ])
        ->findOrFail($peserta_id);

        if (!$peserta->penyelesaianPkl) {
            return back()->with('error', 'Peserta belum ditandai selesai PKL');
        }

        $backUrl = url('/data-penyelesaian');
        $backLabel = 'Kembali';

        return view('admin.surat_selesai', compact('peserta', 'backUrl', 'backLabel'));
    }

    // ==========================================
    // PESERTA — Lihat surat sendiri
    // ==========================================
    public function suratPeserta()
    {
        $userId = session('user_id');
        $peserta = Peserta::with([
            'user',
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user',
            'penilaian',
            'penyelesaianPkl'
        ])
        ->where('user_id', $userId)
        ->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        if (!$peserta->penyelesaianPkl) {
            return view('peserta.surat_belum_selesai', compact('peserta'));
        }

        $backUrl = url('/peserta/dashboard');
        $backLabel = 'Kembali ke Dashboard';

        return view('admin.surat_selesai', compact('peserta', 'backUrl', 'backLabel'));
    }

    // ==========================================
    // MENTOR — Lihat surat mahasiswa bimbingan
    // ==========================================
    public function suratMentor($peserta_id)
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');
        if (!$pesertaIds->contains($peserta_id)) {
            return back()->with('error', 'Anda tidak berhak melihat surat mahasiswa ini');
        }

        $peserta = Peserta::with([
            'user',
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user',
            'penilaian',
            'penyelesaianPkl'
        ])->findOrFail($peserta_id);

        if (!$peserta->penyelesaianPkl) {
            return back()->with('error', 'Peserta ini belum selesai PKL');
        }

        $backUrl = url('/mentor/mahasiswa-bimbingan');
        $backLabel = 'Kembali ke Mahasiswa Bimbingan';

        return view('admin.surat_selesai', compact('peserta', 'backUrl', 'backLabel'));
    }
}