<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Peserta;
use App\Models\Mentor;
use App\Models\Penempatan;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // ==========================================
    // PESERTA — Lihat absensi sendiri
    // ==========================================
    public function indexPeserta()
    {
        $userId  = session('user_id');
        $peserta = Peserta::with('penyelesaianPkl')->where('user_id', $userId)->first();

        if (!$peserta) {
            return redirect('/peserta/dashboard')->with('error', 'Data peserta tidak ditemukan');
        }

        $absensis = Absensi::where('peserta_id', $peserta->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $absenHariIni = Absensi::where('peserta_id', $peserta->id)
            ->whereDate('tanggal', Carbon::today()->toDateString())
            ->first();

        $now       = Carbon::now();
        $jamMasuk  = Carbon::createFromTimeString(config('kpu.jam_masuk'));
        $jamKeluar = Carbon::createFromTimeString(config('kpu.jam_keluar'));

        $bisaAbsenMasuk  = false;
        $bisaAbsenPulang = false;
        $bisaAjukanIzin  = false;

        // Hari ini sudah tercatat izin / sakit
        $sudahIzinHariIni = $absenHariIni && in_array($absenHariIni->status, ['izin', 'sakit']);

        if (!$peserta->penyelesaianPkl && !$now->isWeekend()) {
            if (!$sudahIzinHariIni && $now->gte($jamMasuk) && (!$absenHariIni || !$absenHariIni->jam_masuk)) {
                $bisaAbsenMasuk = true;
            }
            if ($now->gte($jamKeluar) && $absenHariIni && $absenHariIni->jam_masuk && !$absenHariIni->jam_pulang) {
                $bisaAbsenPulang = true;
            }
            // Izin / sakit hanya bisa diajukan kalau hari ini belum ada catatan absensi
            if (!$absenHariIni) {
                $bisaAjukanIzin = true;
            }
        }

        return view('peserta.absensi', compact(
            'absensis', 'peserta', 'absenHariIni',
            'bisaAbsenMasuk', 'bisaAbsenPulang', 'bisaAjukanIzin'
        ));
    }

    // ==========================================
    // PESERTA — Simpan absen (masuk / pulang / izin / sakit)
    // ==========================================
    public function storePeserta(Request $request)
    {
        $userId  = session('user_id');
        $peserta = Peserta::with(['penyelesaianPkl', 'user'])->where('user_id', $userId)->first();

        if (!$peserta) {
            return back()->with('error', 'Data peserta tidak ditemukan.');
        }

        $now   = Carbon::now();
        $jenis = $request->input('jenis');

        if ($peserta->penyelesaianPkl) {
            return back()->with('error', 'Anda sudah menyelesaikan PKL, tidak bisa absen lagi.');
        }

        if ($now->isWeekend()) {
            return back()->with('error', 'Absensi hanya bisa dilakukan hari Senin - Jumat.');
        }

        // ==========================================
        // AJUKAN IZIN / SAKIT
        // ==========================================
        if (in_array($jenis, ['izin', 'sakit'], true)) {
            $keterangan = trim((string) $request->input('keterangan'));

            if (mb_strlen($keterangan) < 5) {
                return back()->with('error', 'Alasan wajib diisi (minimal 5 karakter).');
            }

            if (mb_strlen($keterangan) > 255) {
                return back()->with('error', 'Alasan terlalu panjang (maksimal 255 karakter).');
            }

            $sudahAda = Absensi::where('peserta_id', $peserta->id)
                ->whereDate('tanggal', $now->toDateString())
                ->exists();

            if ($sudahAda) {
                return back()->with('error', 'Absensi hari ini sudah tercatat, tidak bisa mengajukan ' . $jenis . '.');
            }

            Absensi::create([
                'peserta_id' => $peserta->id,
                'tanggal'    => $now->toDateString(),
                'status'     => $jenis,
                'jam_masuk'  => null,
                'jam_pulang' => null,
                'keterangan' => $keterangan,
            ]);

            // ==========================================
            // KIRIM NOTIFIKASI KE MENTOR
            // ==========================================
            $this->notifKeMentor(
                $peserta,
                ucfirst($jenis) . ': ' . ($peserta->user->name ?? 'Peserta'),
                'Mahasiswa bimbingan Anda mengajukan ' . $jenis . ' hari ini. Alasan: ' . $keterangan,
                'warning',
                $jenis === 'sakit' ? 'fa-notes-medical' : 'fa-envelope'
            );

            return redirect('/peserta/absensi')->with('success', ucfirst($jenis) . ' hari ini berhasil dicatat.');
        }

        // ==========================================
        // ABSEN MASUK
        // ==========================================
        if ($jenis === 'masuk') {
            $jamMasuk = Carbon::createFromTimeString(config('kpu.jam_masuk'));

            if ($now->lt($jamMasuk)) {
                return back()->with('error', 'Absen masuk bisa dilakukan mulai jam ' . config('kpu.jam_masuk') . ' WIB.');
            }

            // Kalau hari ini sudah tercatat izin / sakit, tidak boleh absen masuk
            $sudahIzin = Absensi::where('peserta_id', $peserta->id)
                ->whereDate('tanggal', $now->toDateString())
                ->whereIn('status', ['izin', 'sakit'])
                ->exists();

            if ($sudahIzin) {
                return back()->with('error', 'Hari ini Anda tercatat izin/sakit, tidak bisa absen masuk.');
            }

            $sudahMasuk = Absensi::where('peserta_id', $peserta->id)
                ->whereDate('tanggal', $now->toDateString())
                ->whereNotNull('jam_masuk')
                ->exists();

            if ($sudahMasuk) {
                return back()->with('error', 'Anda sudah absen masuk hari ini.');
            }

            Absensi::updateOrCreate(
                ['peserta_id' => $peserta->id, 'tanggal' => $now->toDateString()],
                [
                    'status'     => 'hadir',
                    'jam_masuk'  => $now->format('H:i:s'),
                    'keterangan' => 'Absen masuk pada ' . $now->format('H:i') . ' WIB',
                ]
            );

            // ==========================================
            // KIRIM NOTIFIKASI KE MENTOR
            // ==========================================
            $this->notifKeMentor(
                $peserta,
                'Absen Masuk: ' . ($peserta->user->name ?? 'Peserta'),
                'Mahasiswa bimbingan Anda absen masuk pada ' . $now->format('H:i') . ' WIB.',
                'success',
                'fa-right-to-bracket'
            );

            return redirect('/peserta/absensi')->with('success', 'Absen masuk berhasil pada ' . $now->format('H:i') . ' WIB!');
        }

        // ==========================================
        // ABSEN PULANG
        // ==========================================
        if ($jenis === 'pulang') {
            $jamKeluar = Carbon::createFromTimeString(config('kpu.jam_keluar'));

            if ($now->lt($jamKeluar)) {
                return back()->with('error', 'Absen pulang bisa dilakukan mulai jam ' . config('kpu.jam_keluar') . ' WIB.');
            }

            $absenHariIni = Absensi::where('peserta_id', $peserta->id)
                ->whereDate('tanggal', $now->toDateString())
                ->first();

            if (!$absenHariIni || !$absenHariIni->jam_masuk) {
                return back()->with('error', 'Anda belum absen masuk hari ini.');
            }

            if ($absenHariIni->jam_pulang) {
                return back()->with('error', 'Anda sudah absen pulang hari ini.');
            }

            $absenHariIni->update([
                'jam_pulang' => $now->format('H:i:s'),
                'keterangan' => 'Masuk ' . Carbon::parse($absenHariIni->jam_masuk)->format('H:i') . ' - Pulang ' . $now->format('H:i') . ' WIB',
            ]);

            // ==========================================
            // KIRIM NOTIFIKASI KE MENTOR
            // ==========================================
            $this->notifKeMentor(
                $peserta,
                'Absen Pulang: ' . ($peserta->user->name ?? 'Peserta'),
                'Mahasiswa bimbingan Anda absen pulang pada ' . $now->format('H:i') . ' WIB.',
                'info',
                'fa-right-from-bracket'
            );

            return redirect('/peserta/absensi')->with('success', 'Absen pulang berhasil pada ' . $now->format('H:i') . ' WIB!');
        }

        return back()->with('error', 'Jenis absen tidak valid.');
    }

    // ==========================================
    // HELPER: Kirim notifikasi ke mentor pembimbing peserta
    // ==========================================
    private function notifKeMentor($peserta, $title, $message, $type = 'info', $icon = 'fa-clipboard-check')
    {
        $penempatan = Penempatan::with('mentor')->where('peserta_id', $peserta->id)->first();

        if ($penempatan && $penempatan->mentor) {
            NotificationHelper::send(
                $penempatan->mentor->user_id,
                $title,
                $message,
                $type,
                '/mentor/absensi',
                $icon
            );
        }
    }

    // ==========================================
    // ADMIN — Lihat semua absensi
    // ==========================================
    public function indexAdmin()
    {
        $absensis = Absensi::with('peserta.user')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.data_absensi', compact('absensis'));
    }

    // ==========================================
    // MENTOR — Lihat absensi mahasiswa bimbingan
    // ==========================================
    public function indexMentor()
    {
        $userId = session('user_id');
        $mentor = Mentor::where('user_id', $userId)->first();

        if (!$mentor) {
            return redirect('/mentor/dashboard')->with('error', 'Data mentor tidak ditemukan');
        }

        $pesertaIds = Penempatan::where('mentor_id', $mentor->id)->pluck('peserta_id');

        $absensis = Absensi::with('peserta.user')
            ->whereIn('peserta_id', $pesertaIds)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mentor.absensi', compact('absensis', 'mentor'));
    }
}