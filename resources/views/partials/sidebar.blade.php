<aside class="sidebar">
    <div class="brand">
        <h1>SIPAK KPU</h1>
        <p>Sistem Informasi Pengelolaan PKL KPU</p>
    </div>

    <ul class="menu">
        {{-- ============ MENU ADMIN ============ --}}
        @if(session('user_role') === 'admin')
            <li><a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
            <li><a href="{{ url('/data-mahasiswa') }}" class="{{ request()->is('data-mahasiswa') ? 'active' : '' }}"><i class="fa-solid fa-user-graduate"></i><span>Data Mahasiswa</span></a></li>
            <li><a href="{{ url('/data-mentor') }}" class="{{ request()->is('data-mentor') ? 'active' : '' }}"><i class="fa-solid fa-chalkboard-user"></i><span>Data Mentor</span></a></li>
            <li><a href="{{ url('/data-divisi') }}" class="{{ request()->is('data-divisi') ? 'active' : '' }}"><i class="fa-solid fa-sitemap"></i><span>Data Divisi</span></a></li>
            <li><a href="{{ url('/data-penempatan') }}" class="{{ request()->is('data-penempatan') ? 'active' : '' }}"><i class="fa-solid fa-briefcase"></i><span>Penempatan</span></a></li>
            <li><a href="{{ url('/data-absensi') }}" class="{{ request()->is('data-absensi') ? 'active' : '' }}"><i class="fa-solid fa-clipboard-check"></i><span>Absensi</span></a></li>
            <li><a href="{{ url('/data-jurnal') }}" class="{{ request()->is('data-jurnal') ? 'active' : '' }}"><i class="fa-solid fa-book"></i><span>Jurnal</span></a></li>
            <li><a href="{{ url('/data-tugas') }}" class="{{ request()->is('data-tugas') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i><span>Tugas</span></a></li>
            <li><a href="{{ url('/data-penilaian') }}" class="{{ request()->is('data-penilaian') ? 'active' : '' }}"><i class="fa-solid fa-star"></i><span>Penilaian</span></a></li>
            <li><a href="{{ url('/data-penyelesaian') }}" class="{{ request()->is('data-penyelesaian*') ? 'active' : '' }}"><i class="fa-solid fa-flag-checkered"></i><span>Penyelesaian PKL</span></a></li>
        @endif

        {{-- ============ MENU MENTOR ============ --}}
        @if(session('user_role') === 'mentor')
            <li><a href="{{ url('/mentor/dashboard') }}" class="{{ request()->is('mentor/dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
            <li><a href="{{ url('/mentor/mahasiswa-bimbingan') }}" class="{{ request()->is('mentor/mahasiswa-bimbingan') ? 'active' : '' }}"><i class="fa-solid fa-users"></i><span>Mahasiswa Bimbingan</span></a></li>
            <li><a href="{{ url('/mentor/jurnal') }}" class="{{ request()->is('mentor/jurnal') ? 'active' : '' }}"><i class="fa-solid fa-book-open"></i><span>Validasi Jurnal</span></a></li>
            <li><a href="{{ url('/mentor/absensi') }}" class="{{ request()->is('mentor/absensi') ? 'active' : '' }}"><i class="fa-solid fa-clipboard-list"></i><span>Absensi Mahasiswa</span></a></li>
            <li><a href="{{ url('/mentor/tugas') }}" class="{{ request()->is('mentor/tugas') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i><span>Kelola Tugas</span></a></li>
            <li><a href="{{ url('/mentor/penilaian') }}" class="{{ request()->is('mentor/penilaian') ? 'active' : '' }}"><i class="fa-solid fa-star"></i><span>Penilaian</span></a></li>
        @endif

        {{-- ============ MENU PESERTA ============ --}}
        @if(session('user_role') === 'peserta')
            <li><a href="{{ url('/peserta/dashboard') }}" class="{{ request()->is('peserta/dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
            <li><a href="{{ url('/peserta/jurnal') }}" class="{{ request()->is('peserta/jurnal') ? 'active' : '' }}"><i class="fa-solid fa-book"></i><span>Jurnal Saya</span></a></li>
            <li><a href="{{ url('/peserta/absensi') }}" class="{{ request()->is('peserta/absensi') ? 'active' : '' }}"><i class="fa-solid fa-clock"></i><span>Absensi Saya</span></a></li>
            <li><a href="{{ url('/peserta/tugas') }}" class="{{ request()->is('peserta/tugas') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i><span>Tugas Saya</span></a></li>
            <li><a href="{{ url('/peserta/penilaian') }}" class="{{ request()->is('peserta/penilaian') ? 'active' : '' }}"><i class="fa-solid fa-star"></i><span>Penilaian Saya</span></a></li>
            <li><a href="{{ url('/peserta/surat-selesai') }}" class="{{ request()->is('peserta/surat-selesai') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i><span>Surat Selesai</span></a></li>
        @endif
    </ul>

    {{-- ============ PROFIL USER ============ --}}
    <a href="{{ url('/profile') }}" class="admin-profile" style="text-decoration: none;"
       title="Klik untuk buka Pengaturan Profil">
        <div class="admin-avatar">
            @if(session('user_photo'))
                <img src="{{ asset('storage/' . session('user_photo')) }}" alt="User">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name', 'Guest')) }}&background=random" alt="User">
            @endif
        </div>
        <div>
            <strong>{{ session('user_name', 'Guest') }}</strong>
            <span>{{ ucfirst(session('user_role', 'Belum Login')) }}</span>
        </div>
    </a>

    {{-- ============ TOMBOL LOGOUT ============ --}}
    <button type="button" class="btn-logout-sidebar" onclick="logoutConfirm()">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Keluar</span>
    </button>

    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <script>
        function logoutConfirm() {
            if (confirm('Yakin ingin logout?')) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>
</aside>

{{-- ============================================================ --}}
{{-- STYLE KHUSUS SIDEBAR (mengganti dot dengan ikon) --}}
{{-- ============================================================ --}}
<style>
    /* Hapus dot lama, ganti dengan ikon */
    .sidebar .menu a::before {
        content: none !important;
    }

    /* Style ikon menu */
    .sidebar .menu a i {
        width: 20px;
        font-size: 14px;
        margin-right: 12px;
        text-align: center;
        color: rgba(255, 255, 255, 0.65);
        transition: all 0.25s ease;
        flex-shrink: 0;
    }

    /* Hover: ikon jadi lebih terang & sedikit geser */
    .sidebar .menu a:hover i {
        color: #ffffff;
        transform: scale(1.15);
    }

    /* Aktif: ikon putih terang + garis vertikal di kiri */
    .sidebar .menu a.active i {
        color: #ffffff;
        transform: scale(1.1);
    }

    /* Garis vertikal kiri (indikator aktif) */
    .sidebar .menu a.active::after {
        content: "";
        position: absolute;
        left: -20px;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 22px;
        background: #ffffff;
        border-radius: 0 4px 4px 0;
        animation: slideIndicator 0.3s ease-out;
    }

    @keyframes slideIndicator {
        from { height: 0; opacity: 0; }
        to { height: 22px; opacity: 1; }
    }

    /* Tombol Logout */
    .btn-logout-sidebar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        padding: 11px 15px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        color: rgba(255, 255, 255, 0.85);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        width: 100%;
        text-align: left;
        transition: all 0.25s ease;
    }
    .btn-logout-sidebar:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateX(3px);
    }
    .btn-logout-sidebar i {
        font-size: 14px;
        transition: transform 0.25s ease;
    }
    .btn-logout-sidebar:hover i {
        transform: translateX(3px);
    }

    /* Sidebar collapse mode */
    @media (max-width: 992px) {
        .sidebar .menu a i {
            margin-right: 0;
            font-size: 16px;
        }
        .sidebar:hover .menu a i {
            margin-right: 12px;
            font-size: 14px;
        }
        .sidebar .menu a.active::after {
            left: -10px;
        }
        .btn-logout-sidebar {
            justify-content: center;
            padding: 11px 0;
        }
        .btn-logout-sidebar span {
            display: none;
        }
        .sidebar:hover .btn-logout-sidebar {
            justify-content: flex-start;
            padding: 11px 15px;
        }
        .sidebar:hover .btn-logout-sidebar span {
            display: inline;
        }
    }
</style>