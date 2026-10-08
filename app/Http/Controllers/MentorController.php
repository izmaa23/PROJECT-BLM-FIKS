<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\User;
use App\Models\Divisi;
use App\Models\Subbagian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::with([
            'user',
            'divisi',
            'subbagian'
        ])->get();

        $divisis = Divisi::all();
        $subbagians = Subbagian::all();

        return view('admin.data_mentor', compact('mentors', 'divisis', 'subbagians'));
    }

    // ==========================================
    // TAMBAH MENTOR BARU
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:100',
            'nip'          => 'required|string|max:30|unique:users,username',
            'jabatan'      => 'required|string|max:100',
            'divisi_id'    => 'nullable|exists:divisi,id',
            'subbagian_id' => 'nullable|exists:subbagian,id',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat user (untuk login)
            $user = User::create([
                'username' => $request->nip,
                'name'     => $request->nama,
                'password' => Hash::make('password'), // Password default
                'role'     => 'mentor',
            ]);

            // 2. Buat data mentor
            Mentor::create([
                'user_id'      => $user->id,
                'nip'          => $request->nip,
                'jabatan'      => $request->jabatan,
                'divisi_id'    => $request->divisi_id,
                'subbagian_id' => $request->subbagian_id,
            ]);
        });

        return redirect('/data-mentor')->with('success', 'Mentor berhasil ditambahkan! Password default: password');
    }

    // ==========================================
    // EDIT MENTOR
    // ==========================================
    public function update(Request $request, $id)
    {
        $mentor = Mentor::with('user')->findOrFail($id);

        $request->validate([
            'nama'         => 'required|string|max:100',
            'nip'          => 'required|string|max:30|unique:users,username,' . $mentor->user_id,
            'jabatan'      => 'required|string|max:100',
            'divisi_id'    => 'nullable|exists:divisi,id',
            'subbagian_id' => 'nullable|exists:subbagian,id',
        ]);

        DB::transaction(function () use ($request, $mentor) {
            // Update user
            $mentor->user->update([
                'username' => $request->nip,
                'name'     => $request->nama,
            ]);

            // Update mentor
            $mentor->update([
                'nip'          => $request->nip,
                'jabatan'      => $request->jabatan,
                'divisi_id'    => $request->divisi_id,
                'subbagian_id' => $request->subbagian_id,
            ]);
        });

        return redirect('/data-mentor')->with('success', 'Data mentor berhasil diupdate!');
    }

    // ==========================================
    // HAPUS MENTOR
    // ==========================================
    public function destroy($id)
    {
        $mentor = Mentor::findOrFail($id);

        DB::transaction(function () use ($mentor) {
            $userId = $mentor->user_id;
            $mentor->delete();
            User::where('id', $userId)->delete();
        });

        return redirect('/data-mentor')->with('success', 'Mentor berhasil dihapus!');
    }
}