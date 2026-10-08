<aside class="sidebar">
    <div class="brand">
        <h1>SIPAK KPU</h1>
        <p>Sistem Informasi Pengelolaan PKL KPU</p>
    </div>

    <ul class="menu">
        {{-- ============ MENU ADMIN ============ --}}
        @if(session('user_role') === 'admin')
            <li><a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"><span>Dashboard</span></a></li>
            <li><a href="{{ url('/data-mahasiswa') }}" class="{{ request()->is('data-mahasiswa') ? 'active' : '' }}"><span>Data Mahasiswa</span></a></li>
            <li><a href="{{ url('/data-mentor') }}" class="{{ request()->is('data-mentor') ? 'active' : '' }}"><span>Data Mentor</span></a></li>
            <li><a href="{{ url('/data-divisi') }}" class="{{ request()->is('data-divisi') ? 'active' : '' }}"><span>Data Divisi</span></a></li>
            <li><a href="{{ url('/data-penempatan') }}" class="{{ request()->is('data-penempatan') ? 'active' : '' }}"><span>Penempatan</span></a></li>
            <li><a href="{{ url('/data-absensi') }}" class="{{ request()->is('data-absensi') ? 'active' : '' }}"><span>Absensi</span></a></li>
            <li><a href="{{ url('/data-jurnal') }}" class="{{ request()->is('data-jurnal') ? 'active' : '' }}"><span>Jurnal</span></a></li>
            <li><a href="{{ url('/data-tugas') }}" class="{{ request()->is('data-tugas') ? 'active' : '' }}"><span>Tugas</span></a></li>
            <li><a href="{{ url('/data-penilaian') }}" class="{{ request()->is('data-penilaian') ? 'active' : '' }}"><span>Penilaian</span></a></li>
            <li><a href="{{ url('/data-penyelesaian') }}" class="{{ request()->is('data-penyelesaian*') ? 'active' : '' }}"><span>Penyelesaian PKL</span></a></li>
        @endif

        {{-- ============ MENU MENTOR ============ --}}
        @if(session('user_role') === 'mentor')
            <li><a href="{{ url('/mentor/dashboard') }}" class="{{ request()->is('mentor/dashboard') ? 'active' : '' }}"><span>Dashboard</span></a></li>
            <li><a href="{{ url('/mentor/mahasiswa-bimbingan') }}" class="{{ request()->is('mentor/mahasiswa-bimbingan') ? 'active' : '' }}"><span>Mahasiswa Bimbingan</span></a></li>
            <li><a href="{{ url('/mentor/jurnal') }}" class="{{ request()->is('mentor/jurnal') ? 'active' : '' }}"><span>Validasi Jurnal</span></a></li>
            <li><a href="{{ url('/mentor/absensi') }}" class="{{ request()->is('mentor/absensi') ? 'active' : '' }}"><span>Absensi Mahasiswa</span></a></li>
            <li><a href="{{ url('/mentor/tugas') }}" class="{{ request()->is('mentor/tugas') ? 'active' : '' }}"><span>Kelola Tugas</span></a></li>
            <li><a href="{{ url('/mentor/penilaian') }}" class="{{ request()->is('mentor/penilaian') ? 'active' : '' }}"><span>Penilaian</span></a></li>
        @endif

        {{-- ============ MENU PESERTA ============ --}}
        @if(session('user_role') === 'peserta')
            <li><a href="{{ url('/peserta/dashboard') }}" class="{{ request()->is('peserta/dashboard') ? 'active' : '' }}"><span>Dashboard</span></a></li>
            <li><a href="{{ url('/peserta/jurnal') }}" class="{{ request()->is('peserta/jurnal') ? 'active' : '' }}"><span>Jurnal Saya</span></a></li>
            <li><a href="{{ url('/peserta/absensi') }}" class="{{ request()->is('peserta/absensi') ? 'active' : '' }}"><span>Absensi Saya</span></a></li>
            <li><a href="{{ url('/peserta/tugas') }}" class="{{ request()->is('peserta/tugas') ? 'active' : '' }}"><span>Tugas Saya</span></a></li>
            <li><a href="{{ url('/peserta/penilaian') }}" class="{{ request()->is('peserta/penilaian') ? 'active' : '' }}"><span>Penilaian Saya</span></a></li>
            <li><a href="{{ url('/peserta/surat-selesai') }}" class="{{ request()->is('peserta/surat-selesai') ? 'active' : '' }}"><span>Surat Selesai</span></a></li>
        @endif
    </ul>

    {{-- ============ PROFIL USER ============ --}}
    <div class="admin-profile" onclick="logoutConfirm()" title="Klik untuk logout">
        <div class="admin-avatar">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name', 'Guest')) }}&background=random" alt="User">
        </div>
        <div>
            <strong>{{ session('user_name', 'Guest') }}</strong>
            <span>{{ ucfirst(session('user_role', 'Belum Login')) }}</span>
        </div>
    </div>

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