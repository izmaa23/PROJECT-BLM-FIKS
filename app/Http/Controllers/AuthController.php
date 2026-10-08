<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==========================================
    // Tampilkan form login
    // ==========================================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ==========================================
    // Proses login
    // ==========================================
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Simpan session
            session([
                'user_id'   => $user->id,
                'user_name' => $user->name,
                'user_role' => $user->role,
                'username'  => $user->username,
            ]);

            // ==========================================
            // REDIRECT SESUAI ROLE
            // ==========================================
            if ($user->role === 'admin') {
                return redirect('/dashboard');
            } elseif ($user->role === 'mentor') {
                return redirect('/mentor/dashboard');
            } elseif ($user->role === 'peserta') {
                return redirect('/peserta/dashboard');
            }

            // Fallback (kalau role nggak dikenali)
            return redirect('/login')->with('error', 'Role tidak dikenali');
        }

        return back()->with('error', 'Username atau password salah')->withInput();
    }

    // ==========================================
    // Logout
    // ==========================================
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}