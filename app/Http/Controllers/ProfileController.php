<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peserta;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // ==========================================
    // Tampilkan halaman profil
    // ==========================================
    public function index()
    {
        $userId = session('user_id');
        $user   = User::find($userId);

        if (!$user) {
            return redirect('/login')->with('error', 'Sesi tidak valid, silakan login ulang.');
        }

        $peserta = null;
        $mentor  = null;

        if ($user->role === 'peserta') {
            $peserta = Peserta::where('user_id', $user->id)->first();
        } elseif ($user->role === 'mentor') {
            $mentor = Mentor::where('user_id', $user->id)->first();
        }

        return view('profile.index', compact('user', 'peserta', 'mentor'));
    }

    // ==========================================
    // Update profil (nama, username, no. telp, alamat)
    // ==========================================
    public function update(Request $request)
    {
        $userId = session('user_id');
        $user   = User::find($userId);

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
        ]);

        DB::transaction(function () use ($request, $user) {
            $user->update([
                'name'     => $request->name,
                'username' => $request->username,
            ]);

            if ($user->role === 'peserta') {
                $peserta = Peserta::where('user_id', $user->id)->first();
                if ($peserta) {
                    $peserta->update([
                        'no_telepon' => $request->no_telepon,
                        'alamat'     => $request->alamat,
                    ]);
                }
            }
        });

        session(['user_name' => $user->name]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ==========================================
    // Upload foto profil (dari hasil crop base64)
    // ==========================================
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo_base64' => 'required|string',
        ]);

        $userId = session('user_id');
        $user   = User::find($userId);

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $imageData = $request->photo_base64;

        // Pisahkan header base64
        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $matches)) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $ext = strtolower($matches[1]);
            if ($ext === 'jpeg') $ext = 'jpg';
        } else {
            return back()->with('error', 'Format gambar tidak valid.');
        }

        if (!in_array($ext, ['jpg', 'png', 'webp'])) {
            return back()->with('error', 'Format harus JPG, PNG, atau WebP.');
        }

        $decoded = base64_decode($imageData);
        if ($decoded === false) {
            return back()->with('error', 'Gagal memproses gambar.');
        }

        // Cek ukuran (maks 2MB setelah dikompres)
        if (strlen($decoded) > 2 * 1024 * 1024) {
            return back()->with('error', 'Ukuran file terlalu besar (maks 2MB).');
        }

        // Hapus foto lama kalau ada
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        // Simpan foto baru
        $filename = 'avatars/' . uniqid('av_', true) . '.' . $ext;
        Storage::disk('public')->put($filename, $decoded);

        $user->update(['photo' => $filename]);

        // Simpan ke session biar bisa ditampilkan di sidebar/topbar
        session(['user_photo' => $filename]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    // ==========================================
    // Ganti password
    // ==========================================
    public function updatePassword(Request $request)
    {
        $userId = session('user_id');
        $user   = User::find($userId);

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min'       => 'Password baru minimal 6 karakter.',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        if (Hash::check($request->password_baru, $user->password)) {
            return back()->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}