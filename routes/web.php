<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\MentorDashboardController;
use App\Http\Controllers\PesertaDashboardController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PenyelesaianPklController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/login');
});

// ADMIN
Route::middleware(['role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    Route::get('/data-mahasiswa', [PesertaController::class, 'index']);
    Route::post('/data-mahasiswa', [PesertaController::class, 'store']);
    Route::put('/data-mahasiswa/{id}', [PesertaController::class, 'update']);
    Route::delete('/data-mahasiswa/{id}', [PesertaController::class, 'destroy']);
    
    Route::get('/data-mentor', [MentorController::class, 'index']);
    Route::post('/data-mentor', [MentorController::class, 'store']);
    Route::put('/data-mentor/{id}', [MentorController::class, 'update']);
    Route::delete('/data-mentor/{id}', [MentorController::class, 'destroy']);
    
    Route::get('/data-divisi', [DivisiController::class, 'index']);
    
    Route::get('/data-penempatan', [PenempatanController::class, 'index']);
    Route::post('/data-penempatan', [PenempatanController::class, 'store']);
    Route::put('/data-penempatan/{id}', [PenempatanController::class, 'update']);
    Route::delete('/data-penempatan/{id}', [PenempatanController::class, 'destroy']);
    
    Route::get('/data-absensi', [AbsensiController::class, 'indexAdmin']);
    
    // JURNAL (admin)
    Route::get('/data-jurnal', [KegiatanController::class, 'indexAdmin']);
        // Jurnal (admin)
    Route::get('/data-jurnal', [KegiatanController::class, 'indexAdmin']);
    
    // Tugas (admin)
    Route::get('/data-tugas', [TugasController::class, 'indexAdmin']);
        // Penilaian (admin lihat semua)
    Route::get('/data-penilaian', [PenilaianController::class, 'indexAdmin']);
});

    // Penyelesaian PKL
    Route::get('/data-penyelesaian', [PenyelesaianPklController::class, 'index']);
    Route::post('/data-penyelesaian', [PenyelesaianPklController::class, 'store']);
    Route::delete('/data-penyelesaian/{id}', [PenyelesaianPklController::class, 'destroy']);
    Route::get('/data-penyelesaian/{peserta_id}/surat', [PenyelesaianPklController::class, 'surat']);

Route::middleware(['role:mentor'])->group(function () {
    Route::get('/mentor/dashboard', [MentorDashboardController::class, 'index']);
    Route::get('/mentor/mahasiswa-bimbingan', [MentorDashboardController::class, 'mahasiswaBimbingan']);
    Route::get('/mentor/absensi', [AbsensiController::class, 'indexMentor']);
    Route::get('/mentor/jurnal', [KegiatanController::class, 'indexMentor']);
    Route::post('/mentor/jurnal/{id}/validasi', [KegiatanController::class, 'validasi']);
    Route::get('/mentor/tugas', [TugasController::class, 'indexMentor']);
    Route::post('/mentor/tugas', [TugasController::class, 'storeMentor']);
    Route::put('/mentor/tugas/{id}/validasi', [TugasController::class, 'validasi']);
    Route::delete('/mentor/tugas/{id}', [TugasController::class, 'destroyMentor']);
    Route::get('/mentor/penilaian', [PenilaianController::class, 'indexMentor']);
    Route::post('/mentor/penilaian', [PenilaianController::class, 'storeMentor']);
        // Lihat surat mahasiswa bimbingan
    Route::get('/mentor/surat/{peserta_id}', [PenyelesaianPklController::class, 'suratMentor']);
        // Tandai selesai PKL
    Route::post('/mentor/penyelesaian', [PenyelesaianPklController::class, 'storeMentor']);
        // Penilaian mahasiswa bimbingan
    Route::get('/mentor/penilaian', [PenilaianController::class, 'indexMentor']);
    Route::post('/mentor/penilaian', [PenilaianController::class, 'storeMentor']);
});

// PESERTA
Route::middleware(['role:peserta'])->group(function () {
    Route::get('/peserta/dashboard', [PesertaDashboardController::class, 'index']);
    Route::get('/peserta/absensi', [AbsensiController::class, 'indexPeserta']);
    Route::post('/peserta/absensi', [AbsensiController::class, 'storePeserta']);
    
        // JURNAL (peserta)
    Route::get('/peserta/jurnal', [KegiatanController::class, 'indexPeserta']);
    Route::post('/peserta/jurnal', [KegiatanController::class, 'storePeserta']);
    Route::delete('/peserta/jurnal/{id}', [KegiatanController::class, 'destroyPeserta']);
    
    // TUGAS (peserta)
    Route::get('/peserta/tugas', [TugasController::class, 'indexPeserta']);
    Route::put('/peserta/tugas/{id}', [TugasController::class, 'updatePeserta']);
        // Surat selesai saya
    Route::get('/peserta/surat-selesai', [PenyelesaianPklController::class, 'suratPeserta']);
        // Penilaian saya
    Route::get('/peserta/penilaian', [PenilaianController::class, 'indexPeserta']);
});


// PROFIL (semua role)
Route::get('/profile', [ProfileController::class, 'index']);
Route::put('/profile', [ProfileController::class, 'update']);
Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);


// NOTIFIKASI (semua role)
Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/notifications/dropdown', [NotificationController::class, 'dropdown']);
Route::get('/notifications/{id}/read', [NotificationController::class, 'markRead']);
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead']);