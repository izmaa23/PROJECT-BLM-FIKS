<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\User;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    public function index()
    {
        // Tambahkan 'penyelesaianPkl' di dalam array with()
        $peserta = Peserta::with([
            'user',
            'penyelesaianPkl', // <-- INI DITAMBAHKAN
            'penempatan.divisi',
            'penempatan.subbagian',
            'penempatan.mentor.user'
        ])->get();

        // Perhatikan: gunakan variabel $peserta (bukan $pesertas)
        // dan view 'admin.data_mhs' sesuai kode asli Anda
        return view('admin.data_mhs', compact('peserta'));
    }

    // ==========================================
    // TAMBAH PESERTA BARU
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:100',
            'nim'             => 'required|string|max:30|unique:users,username',
            'jenis_peserta'   => 'required|in:siswa,mahasiswa',
            'jurusan'         => 'required|string|max:150',
            'universitas'     => 'required|string|max:150',
            'no_telepon'      => 'nullable|string|max:20',
            'alamat'          => 'nullable|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->nim,
                'name'     => $request->nama,
                'password' => Hash::make('password'),
                'role'     => 'peserta',
            ]);

            Peserta::create([
                'user_id'         => $user->id,
                'jenis_peserta'   => $request->jenis_peserta,
                'asal_instansi'   => $request->universitas,
                'jurusan'         => $request->jurusan,
                'no_telepon'      => $request->no_telepon,
                'alamat'          => $request->alamat,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ]);
        });

        return redirect('/data-mahasiswa')->with('success', 'Peserta berhasil ditambahkan! Password default: password');
    }

    // ==========================================
    // EDIT PESERTA
    // ==========================================
    public function update(Request $request, $id)
    {
        $peserta = Peserta::with('user')->findOrFail($id);

        $request->validate([
            'nama'            => 'required|string|max:100',
            'nim'             => 'required|string|max:30|unique:users,username,' . $peserta->user_id,
            'jenis_peserta'   => 'required|in:siswa,mahasiswa',
            'jurusan'         => 'required|string|max:150',
            'universitas'     => 'required|string|max:150',
            'no_telepon'      => 'nullable|string|max:20',
            'alamat'          => 'nullable|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        DB::transaction(function () use ($request, $peserta) {
            $peserta->user->update([
                'username' => $request->nim,
                'name'     => $request->nama,
            ]);

            $peserta->update([
                'jenis_peserta'   => $request->jenis_peserta,
                'asal_instansi'   => $request->universitas,
                'jurusan'         => $request->jurusan,
                'no_telepon'      => $request->no_telepon,
                'alamat'          => $request->alamat,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ]);
        });

        return redirect('/data-mahasiswa')->with('success', 'Data peserta berhasil diupdate!');
    }

    // ==========================================
    // HAPUS PESERTA
    // ==========================================
    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);

        DB::transaction(function () use ($peserta) {
            Penempatan::where('peserta_id', $peserta->id)->delete();
            $userId = $peserta->user_id;
            $peserta->delete();
            User::where('id', $userId)->delete();
        });

        return redirect('/data-mahasiswa')->with('success', 'Peserta berhasil dihapus!');
    }
}