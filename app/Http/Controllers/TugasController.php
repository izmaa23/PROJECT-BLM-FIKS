<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TugasController extends Controller
{
    // ==========================================
    // MENTOR — List semua tugas yang diberikan
    // ==========================================
    public function indexMentor()
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $tugases = Tugas::with('peserta.user')
            ->where('mentor_id', $mentor->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $pesertaBimbingan = Penempatan::with('peserta.user')
            ->where('mentor_id', $mentor->id)
            ->get();

        return view('mentor.tugas', compact('tugases', 'mentor', 'pesertaBimbingan'));
    }

    // ==========================================
    // MENTOR — Simpan tugas baru
    // ==========================================
    public function storeMentor(Request $request)
    {
        $userId = session('user_id');
        $mentor = Mentor::with('user')->where('user_id', $userId)->first();

        if (!$mentor) {
            return back()->with('error', 'Data mentor tidak ditemukan');
        }

        $request->validate([
            'peserta_id' => 'required|exists:peserta,id',
            'judul'      => 'required|string|max:200',
            'deskripsi'  => 'required|string',
            'deadline'   => 'required|date|after_or_equal:today',
        ]);

        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');
        if (!$pesertaIds->contains($request->peserta_id)) {
            return back()->with('error', 'Anda hanya bisa memberi tugas ke mahasiswa bimbingan Anda');
        }

        Tugas::create([
            'peserta_id' => $request->peserta_id,
            'mentor_id'  => $mentor->id,
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'deadline'   => $request->deadline,
            'status'     => 'belum',
        ]);

        // ==========================================
        // KIRIM NOTIFIKASI KE PESERTA
        // ==========================================
        $peserta = Peserta::find($request->peserta_id);

        if ($peserta) {
            NotificationHelper::send(
                $peserta->user_id,
                'Tugas Baru: ' . $request->judul,
                'Anda mendapat tugas baru dari mentor ' . ($mentor->user->name ?? 'Anda') .
                    '. Deadline: ' . Carbon::parse($request->deadline)->isoFormat('D MMMM Y') . '.',
                'info',
                '/peserta/tugas',
                'fa-list-check'
            );
        }

        return redirect('/mentor/tugas')->with('success', 'Tugas berhasil diberikan!');
    }

    // ==========================================
    // MENTOR — Update status & catatan
    // ==========================================
    public function validasi(Request $request, $id)
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return back()->with('error', 'Data mentor tidak ditemukan');
        }

        $request->validate([
            'status'         => 'required|in:belum,sedang,selesai,terlambat',
            'catatan_mentor' => 'nullable|string|max:1000',
        ]);

        $tugas = Tugas::where('id', $id)
            ->where('mentor_id', $mentor->id)
            ->firstOrFail();

        $tugas->update([
            'status'         => $request->status,
            'catatan_mentor' => $request->catatan_mentor,
        ]);

        // ==========================================
        // KIRIM NOTIFIKASI KE PESERTA (kalau status berubah signifikan)
        // ==========================================
        $peserta = Peserta::find($tugas->peserta_id);

        if ($peserta && $request->catatan_mentor) {
            NotificationHelper::send(
                $peserta->user_id,
                'Catatan Baru untuk Tugas: ' . $tugas->judul,
                'Mentor memberi catatan: ' . $request->catatan_mentor,
                'info',
                '/peserta/tugas',
                'fa-comment-dots'
            );
        }

        return back()->with('success', 'Tugas berhasil diupdate!');
    }

    // ==========================================
    // MENTOR — Hapus tugas
    // ==========================================
    public function destroyMentor($id)
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        $tugas = Tugas::where('id', $id)
            ->where('mentor_id', $mentor->id)
            ->firstOrFail();

        $tugas->delete();

        return back()->with('success', 'Tugas berhasil dihapus!');
    }

    // ==========================================
    // PESERTA — Lihat tugas sendiri
    // ==========================================
    public function indexPeserta()
    {
        $userId = session('user_id');
        $peserta = Peserta::where('user_id', $userId)->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        $tugases = Tugas::with('mentor.user')
            ->where('peserta_id', $peserta->id)
            ->orderBy('deadline', 'asc')
            ->get();

        return view('peserta.tugas', compact('tugases', 'peserta'));
    }

    // ==========================================
    // PESERTA — Update status & hasil
    // ==========================================
    public function updatePeserta(Request $request, $id)
    {
        $userId = session('user_id');
        $peserta = Peserta::with('user')->where('user_id', $userId)->first();

        if (!$peserta) {
            return back()->with('error', 'Data peserta tidak ditemukan');
        }

        $tugas = Tugas::where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->firstOrFail();

        $request->validate([
            'status'      => 'required|in:belum,sedang,selesai',
            'hasil_kerja' => 'nullable|string|max:2000',
        ]);

        $statusLama = $tugas->status;

        $updateData = [
            'status'      => $request->status,
            'hasil_kerja' => $request->hasil_kerja,
        ];

        if ($request->status === 'selesai') {
            $updateData['tanggal_selesai'] = Carbon::today()->toDateString();
        }

        $tugas->update($updateData);

        // ==========================================
        // KIRIM NOTIFIKASI KE MENTOR (kalau baru selesai)
        // ==========================================
        if ($request->status === 'selesai' && $statusLama !== 'selesai') {
            $mentor = Mentor::with('user')->find($tugas->mentor_id);

            if ($mentor) {
                NotificationHelper::send(
                    $mentor->user_id,
                    'Tugas Selesai: ' . $tugas->judul,
                    ($peserta->user->name ?? 'Peserta') . ' telah menyelesaikan tugas ini. Silakan cek hasil kerjanya.',
                    'success',
                    '/mentor/tugas',
                    'fa-circle-check'
                );
            }
        }

        return back()->with('success', 'Tugas berhasil diupdate!');
    }

    // ==========================================
    // ADMIN — Lihat semua tugas
    // ==========================================
    public function indexAdmin()
    {
        $tugases = Tugas::with(['peserta.user', 'mentor.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.data_tugas', compact('tugases'));
    }
}