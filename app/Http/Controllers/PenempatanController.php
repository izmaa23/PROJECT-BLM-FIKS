<?php

namespace App\Http\Controllers;

use App\Models\Penempatan;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Divisi;
use App\Models\Subbagian;
use Illuminate\Http\Request;

class PenempatanController extends Controller
{
    public function index()
    {
        $penempatans = Penempatan::with([
            'peserta.user',
            'divisi',
            'subbagian',
            'mentor.user'
        ])->latest()->get();

        // Data untuk dropdown di modal
        // Cuma tampilkan peserta yang belum ditempatkan
        $pesertas = Peserta::with('user')
            ->whereDoesntHave('penempatan')
            ->get();

        // Untuk edit — kita butuh semua peserta
        $semuaPeserta = Peserta::with('user')->get();

        $mentors = Mentor::with('user')->get();
        $divisis = Divisi::all();
        $subbagians = Subbagian::all();

        return view('admin.data_penempatan', compact(
            'penempatans', 'pesertas', 'semuaPeserta', 
            'mentors', 'divisis', 'subbagians'
        ));
    }

    // ==========================================
    // TAMBAH PENEMPATAN BARU
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'peserta_id'      => 'required|exists:peserta,id|unique:penempatan,peserta_id',
            'divisi_id'       => 'required|exists:divisi,id',
            'subbagian_id'    => 'required|exists:subbagian,id',
            'mentor_id'       => 'required|exists:mentor,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ], [
            'peserta_id.unique' => 'Peserta ini sudah ditempatkan sebelumnya. Edit data yang ada untuk mengubah.',
        ]);

        Penempatan::create($request->only([
            'peserta_id', 'divisi_id', 'subbagian_id', 'mentor_id',
            'tanggal_mulai', 'tanggal_selesai'
        ]));

        return redirect('/data-penempatan')->with('success', 'Penempatan berhasil ditambahkan!');
    }

    // ==========================================
    // EDIT PENEMPATAN
    // ==========================================
    public function update(Request $request, $id)
    {
        $penempatan = Penempatan::findOrFail($id);

        $request->validate([
            'peserta_id'      => 'required|exists:peserta,id|unique:penempatan,peserta_id,' . $id,
            'divisi_id'       => 'required|exists:divisi,id',
            'subbagian_id'    => 'required|exists:subbagian,id',
            'mentor_id'       => 'required|exists:mentor,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $penempatan->update($request->only([
            'peserta_id', 'divisi_id', 'subbagian_id', 'mentor_id',
            'tanggal_mulai', 'tanggal_selesai'
        ]));

        return redirect('/data-penempatan')->with('success', 'Penempatan berhasil diupdate!');
    }

    // ==========================================
    // HAPUS PENEMPATAN
    // ==========================================
    public function destroy($id)
    {
        $penempatan = Penempatan::findOrFail($id);
        $penempatan->delete();

        return redirect('/data-penempatan')->with('success', 'Penempatan berhasil dihapus!');
    }
}