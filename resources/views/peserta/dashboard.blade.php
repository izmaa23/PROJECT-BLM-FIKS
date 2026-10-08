<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - SIPAK KPU</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-red: #c91c1c;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --white: #ffffff;
            --green-bg: #d1fae5;
            --green-text: #059669;
            --blue-bg: #dbeafe;
            --blue-text: #2563eb;
            --yellow-bg: #fef3c7;
            --yellow-text: #d97706;
            --purple-bg: #ede9fe;
            --purple-text: #7c3aed;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        .dashboard { display: flex; min-height: 100vh; }

        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 250px;
            background: var(--primary-red);
            color: var(--white);
            padding: 25px 20px;
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .brand { margin-bottom: 35px; padding-left: 10px; }
        .brand h1 { font-size: 22px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 5px; }
        .brand p { font-size: 10px; line-height: 1.4; opacity: 0.8; font-weight: 400; }

        .menu { list-style: none; flex-grow: 1; }
        .menu li { margin-bottom: 6px; }
        .menu a {
            display: flex; align-items: center; position: relative;
            height: 42px; padding: 0 15px;
            color: rgba(255, 255, 255, 0.8); text-decoration: none;
            font-size: 13.5px; font-weight: 500; border-radius: 8px;
            transition: all 0.2s ease; white-space: nowrap;
        }
        .menu a::before {
            content: ""; width: 6px; height: 6px;
            background: rgba(255, 255, 255, 0.5); border-radius: 50%;
            margin-right: 12px; flex-shrink: 0; transition: all 0.2s ease;
        }
        .menu a:hover { background: rgba(255, 255, 255, 0.1); color: var(--white); }
        .menu a.active { background: rgba(255, 255, 255, 0.15); color: var(--white); font-weight: 600; }
        .menu a.active::before { width: 6px; height: 18px; border-radius: 4px; background: var(--white); }

        .admin-profile {
            margin-top: auto; padding: 15px;
            display: flex; align-items: center; gap: 12px;
            background: rgba(255, 255, 255, 0.1); border-radius: 10px;
            white-space: nowrap; cursor: pointer; transition: background 0.2s ease;
        }
        .admin-profile:hover { background: rgba(255, 255, 255, 0.15); }
        .admin-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: #e2e8f0; overflow: hidden; flex-shrink: 0;
        }
        .admin-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .admin-profile strong { display: block; font-size: 12px; margin-bottom: 3px; color: var(--white); }
        .admin-profile span { font-size: 10px; color: rgba(255, 255, 255, 0.7); }

        .main {
            margin-left: 250px;
            flex: 1;
            padding: 25px 30px;
            transition: margin-left 0.3s ease;
            width: calc(100% - 250px);
        }

        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 25px; gap: 20px;
        }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px;
        }
        .search-wrapper input {
            width: 100%; padding: 11px 15px 11px 40px;
            border: 1px solid var(--border-color); border-radius: 8px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
        }
        .search-wrapper input:focus { border-color: var(--primary-red); }

        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .notification { position: relative; font-size: 18px; color: var(--text-muted); cursor: pointer; }
        .notification .badge {
            position: absolute; top: -5px; right: -8px;
            background: var(--primary-red); color: white;
            font-size: 9px; font-weight: 700; padding: 2px 5px; border-radius: 10px;
        }
        .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .profile-info { text-align: right; }
        .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .profile-info span { font-size: 10px; color: var(--text-muted); }
        .profile-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            overflow: hidden; background: #e2e8f0;
        }
        .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .welcome {
            background: linear-gradient(135deg, var(--primary-red) 0%, #a31515 100%);
            color: var(--white);
            border-radius: 12px;
            padding: 24px 28px;
            margin-bottom: 20px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(201, 28, 28, 0.2);
        }
        .welcome h2 { font-size: 20px; font-weight: 600; margin-bottom: 8px; }
        .welcome p { font-size: 12.5px; opacity: 0.9; font-weight: 400; }
        .date {
            background: rgba(255, 255, 255, 0.15);
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 12px; font-weight: 500;
            display: flex; align-items: center; gap: 8px;
            white-space: nowrap; backdrop-filter: blur(4px);
        }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 20px; }
        .stat-card {
            background: var(--white); border: 1px solid var(--border-color);
            border-radius: 12px; padding: 20px;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -10px rgba(0,0,0,0.08); }
        .stat-card p { color: var(--text-muted); font-size: 12.5px; font-weight: 500; margin-bottom: 15px; }
        .stat-card h3 { font-size: 28px; font-weight: 700; color: var(--text-dark); }
        .stat-icon {
            position: absolute; top: 20px; right: 20px;
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-purple { background: #f3e8ff; color: #9333ea; }
        .icon-blue { background: #eff6ff; color: #2563eb; }

        .card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s ease;
        }
        .card:hover { box-shadow: 0 10px 25px -15px rgba(0,0,0,0.1); }
        .card-title { font-size: 16px; font-weight: 600; margin-bottom: 6px; color: var(--text-dark); display: flex; align-items: center; gap: 8px; }
        .card-title i { color: var(--primary-red); }
        .card-subtitle { font-size: 11.5px; color: var(--text-muted); margin-bottom: 20px; }

        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .info-item { background: #f8fafc; padding: 15px; border-radius: 8px; }
        .info-item label {
            font-size: 10.5px; color: var(--text-muted);
            text-transform: uppercase; font-weight: 600;
            display: block; margin-bottom: 5px; letter-spacing: 0.3px;
        }
        .info-item p { font-size: 14px; color: var(--text-dark); font-weight: 500; }

        .badge {
            display: inline-block; padding: 4px 12px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-mahasiswa { background: var(--blue-bg); color: var(--blue-text); }
        .badge-siswa { background: var(--yellow-bg); color: var(--yellow-text); }
        .badge-aktif { background: var(--green-bg); color: var(--green-text); }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 40px; opacity: 0.3; display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 13.5px; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .info-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 992px) {
            .sidebar { width: 75px; padding: 25px 10px; }
            .brand h1 { font-size: 14px; text-align: center; }
            .brand p { display: none; }
            .menu a { justify-content: center; padding: 0; font-size: 0; }
            .menu a::before { margin: 0; width: 8px; height: 8px; }
            .menu a.active::before { width: 8px; height: 20px; }
            .admin-profile { justify-content: center; padding: 10px; }
            .admin-profile > div:last-child { display: none; }
            .main { margin-left: 75px; width: calc(100% - 75px); }
            
            .sidebar:hover { width: 250px; padding: 25px 20px; }
            .sidebar:hover .brand h1 { font-size: 22px; text-align: left; }
            .sidebar:hover .brand p { display: block; }
            .sidebar:hover .menu a { justify-content: flex-start; padding: 0 15px; font-size: 13.5px; }
            .sidebar:hover .menu a::before { margin-right: 12px; width: 6px; height: 6px; }
            .sidebar:hover .menu a.active::before { width: 6px; height: 18px; }
            .sidebar:hover .admin-profile { justify-content: flex-start; padding: 15px; }
            .sidebar:hover .admin-profile > div:last-child { display: block; }
        }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
            .welcome { flex-direction: column; align-items: flex-start; padding: 20px; }
            .date { width: 100%; justify-content: center; }
            .topbar { flex-direction: column; align-items: stretch; }
            .search-wrapper { width: 100%; max-width: 100%; }
            .topbar-right { justify-content: space-between; }
            .profile-info { display: none; }
        }
    </style>
</head>
<body>

<div class="dashboard">

    @include('partials.sidebar')

    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar animate-fade-in">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari jurnal, absensi, atau tugas...">
            </div>
            <div class="topbar-right">
                <div class="notification">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <div class="profile">
                    <div class="profile-info">
                        <strong>{{ session('user_name', 'Guest') }}</strong>
                        <span>{{ ucfirst(session('user_role', 'Belum Login')) }}</span>
                    </div>
                    <div class="profile-avatar">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name', 'Guest')) }}&background=random" alt="User">
                    </div>
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <div class="welcome animate-fade-in delay-1">
            <div>
                <h2>Selamat Datang, {{ session('user_name') }}!</h2>
                <p>Dashboard Peserta PKL — Pantau progress kegiatan Anda di sini</p>
            </div>
            <div class="date">
                <i class="fa-regular fa-calendar"></i>
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="stats-grid animate-fade-in delay-2">
            <div class="stat-card">
                <p>Jurnal Diisi</p>
                <h3>0</h3>
                <div class="stat-icon icon-red"><i class="fa-solid fa-book"></i></div>
            </div>
            <div class="stat-card">
                <p>Jurnal Tervalidasi</p>
                <h3>0</h3>
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="stat-card">
                <p>Kehadiran</p>
                <h3>0</h3>
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-clipboard-check"></i></div>
            </div>
            <div class="stat-card">
                <p>Tugas Selesai</p>
                <h3>0</h3>
                <div class="stat-icon icon-purple"><i class="fa-solid fa-clipboard-list"></i></div>
            </div>
        </div>

        <!-- DATA DIRI -->
        @if(isset($peserta) && $peserta)
        <div class="card animate-fade-in delay-2">
            <div class="card-title"><i class="fa-solid fa-user"></i> Data Diri</div>
            <div class="card-subtitle">Informasi profil Anda sebagai peserta PKL</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Lengkap</label>
                    <p>{{ $peserta->user->name ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>NIM / NIS</label>
                    <p>{{ $peserta->user->username ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>Jenis Peserta</label>
                    <p>
                        <span class="badge {{ $peserta->jenis_peserta === 'siswa' ? 'badge-siswa' : 'badge-mahasiswa' }}">
                            {{ ucfirst($peserta->jenis_peserta ?? '-') }}
                        </span>
                    </p>
                </div>
                <div class="info-item">
                    <label>Jurusan</label>
                    <p>{{ $peserta->jurusan ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>Asal Instansi</label>
                    <p>{{ $peserta->asal_instansi ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>No. Telepon</label>
                    <p>{{ $peserta->no_telepon ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- STATUS PKL (BARU) -->
        <!-- ========================================== -->
        <div class="card animate-fade-in delay-3">
            <div class="card-title"><i class="fa-solid fa-flag-checkered"></i> Status PKL</div>
            <div class="card-subtitle">Status kelulusan & surat keterangan PKL Anda</div>
            
            @if($peserta->penyelesaianPkl)
                <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 25px; border-radius: 12px; text-align: center;">
                    <i class="fa-solid fa-circle-check" style="font-size: 40px; margin-bottom: 10px;"></i>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 5px;">SELESAI</h3>
                    <p style="font-size: 13px; opacity: 0.9; margin-bottom: 15px;">
                        Tanggal Selesai: {{ \Carbon\Carbon::parse($peserta->penyelesaianPkl->tanggal_selesai)->format('d F Y') }}
                    </p>
                    <a href="{{ url('/peserta/surat-selesai') }}" style="background: white; color: #059669; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-file-alt"></i> Lihat Surat Selesai
                    </a>
                </div>
            @else
                <div style="background: #fffbeb; color: #d97706; padding: 20px; border-radius: 12px; text-align: center; border: 1px solid #fef3c7;">
                    <i class="fa-solid fa-hourglass-half" style="font-size: 30px; margin-bottom: 8px;"></i>
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 5px;">Sedang Berjalan</h3>
                    <p style="font-size: 12.5px; opacity: 0.9;">PKL Anda masih berjalan. Surat akan tersedia setelah selesai & diverifikasi admin.</p>
                </div>
            @endif
        </div>
        @endif

        <!-- PENEMPATAN -->
        <div class="card animate-fade-in delay-3">
            <div class="card-title"><i class="fa-solid fa-briefcase"></i> Penempatan PKL</div>
            <div class="card-subtitle">Detail penempatan Anda selama PKL di KPU</div>

            @if(isset($penempatan) && $penempatan)
                <div class="info-grid">
                    <div class="info-item">
                        <label>Divisi</label>
                        <p>{{ $penempatan->divisi->nama_divisi ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Subbagian</label>
                        <p>{{ $penempatan->subbagian->nama_subbagian ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Mentor Pembimbing</label>
                        <p>{{ $penempatan->mentor->user->name ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Jabatan Mentor</label>
                        <p>{{ $penempatan->mentor->jabatan ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Mulai</label>
                        <p>{{ $penempatan->tanggal_mulai ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Selesai</label>
                        <p>{{ $penempatan->tanggal_selesai ?? '-' }}</p>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-hourglass-half"></i>
                    <p>Anda belum ditempatkan di divisi manapun. Hubungi admin untuk informasi lebih lanjut.</p>
                </div>
            @endif
        </div>

    </main>
</div>

</body>
</html>