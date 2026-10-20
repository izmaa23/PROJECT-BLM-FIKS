<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mentor - SIPAK KPU</title>
    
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
        @keyframes rowFadeIn {
            from { opacity: 0; transform: translateY(8px); }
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
            text-decoration: none; color: inherit;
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

        /* TOPBAR */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 25px; gap: 20px;
        }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px; pointer-events: none;
        }
        .search-wrapper input {
            width: 100%; padding: 11px 15px 11px 40px;
            border: 1px solid var(--border-color); border-radius: 8px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: white;
        }
        .search-wrapper input:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201,28,28,0.08); }

        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .topbar-right .profile-info { text-align: right; }
        .topbar-right .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .topbar-right .profile-info span { font-size: 10px; color: var(--text-muted); }
        .topbar-right .profile-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            overflow: hidden; background: #e2e8f0;
        }
        .topbar-right .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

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

        .mhs-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 15px; }
        .mhs-card {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 15px;
            display: flex; align-items: center; gap: 12px;
            transition: all 0.2s ease;
            position: relative;
            animation: rowFadeIn 0.4s ease-out forwards;
            opacity: 0;
        }
        .mhs-card:nth-child(1) { animation-delay: 0.05s; }
        .mhs-card:nth-child(2) { animation-delay: 0.10s; }
        .mhs-card:nth-child(3) { animation-delay: 0.15s; }
        .mhs-card:nth-child(4) { animation-delay: 0.20s; }
        .mhs-card:nth-child(5) { animation-delay: 0.25s; }
        .mhs-card:nth-child(n+6) { animation-delay: 0.30s; }
        .mhs-card:hover { background: white; border-color: #cbd5e1; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .mhs-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            overflow: hidden; flex-shrink: 0; background: #e2e8f0;
        }
        .mhs-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .mhs-info { flex: 1; min-width: 0; }
        .mhs-name { font-size: 13.5px; font-weight: 600; color: var(--text-dark); margin-bottom: 3px; }
        .mhs-detail { font-size: 11px; color: var(--text-muted); }

        .badge-status-pkl {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9.5px;
            font-weight: 700;
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-selesai { background: var(--green-bg); color: var(--green-text); }
        .badge-berjalan { background: var(--yellow-bg); color: var(--yellow-text); }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 40px; opacity: 0.3; display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 13.5px; }

        .search-info {
            background: var(--blue-bg); color: var(--blue-text);
            padding: 12px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 500;
            margin-bottom: 15px; display: none;
            align-items: center; gap: 10px;
        }
        .search-info.active { display: flex; }
        .search-info strong { color: #1e40af; }

        .info-box {
            background: var(--blue-bg);
            color: var(--blue-text);
            padding: 15px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-top: 15px;
            line-height: 1.6;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .info-box i { font-size: 16px; flex-shrink: 0; margin-top: 2px; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .info-grid, .mhs-grid { grid-template-columns: 1fr; }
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

        {{-- TOPBAR --}}
        @include('partials.topbar', [
            'searchId' => 'topbar-search',
            'searchPlaceholder' => 'Cari nama mahasiswa bimbingan...',
            'searchOnkeyup' => 'filterMahasiswa()'
        ])

        <!-- WELCOME -->
        <div class="welcome animate-fade-in delay-1">
            <div>
                <h2>Selamat Datang, {{ session('user_name') }}!</h2>
                <p>Dashboard Mentor — Kelola mahasiswa bimbingan Anda di sini</p>
            </div>
            <div class="date">
                <i class="fa-regular fa-calendar"></i>
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="stats-grid animate-fade-in delay-2">
            <div class="stat-card">
                <p>Mahasiswa Bimbingan</p>
                <h3 id="stat-total">{{ count($mahasiswaBimbingan ?? []) }}</h3>
                <div class="stat-icon icon-red"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="stat-card">
                <p>Selesai PKL</p>
                <h3>{{ collect($mahasiswaBimbingan)->filter(fn($m) => $m->peserta->penyelesaianPkl ?? false)->count() }}</h3>
                <div class="stat-icon icon-green"><i class="fa-solid fa-graduation-cap"></i></div>
            </div>
            <div class="stat-card">
                <p>Sedang Berjalan</p>
                <h3>{{ collect($mahasiswaBimbingan)->filter(fn($m) => !($m->peserta->penyelesaianPkl ?? false))->count() }}</h3>
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-hourglass-half"></i></div>
            </div>
            <div class="stat-card">
                <p>Jurnal Perlu Validasi</p>
                <h3>0</h3>
                <div class="stat-icon icon-blue"><i class="fa-solid fa-book"></i></div>
            </div>
        </div>

        <!-- DATA DIRI MENTOR -->
        <div class="card animate-fade-in delay-2">
            <div class="card-title"><i class="fa-solid fa-user"></i> Data Diri</div>
            <div class="card-subtitle">Informasi profil Anda sebagai mentor</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Lengkap</label>
                    <p>{{ $mentor->user->name ?? session('user_name') }}</p>
                </div>
                <div class="info-item">
                    <label>NIP / NIDN</label>
                    <p>{{ $mentor->nip ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>Jabatan</label>
                    <p>{{ $mentor->jabatan ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label>Divisi / Subbagian</label>
                    <p>{{ $mentor->divisi->nama_divisi ?? $mentor->subbagian->nama_subbagian ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- MAHASISWA BIMBINGAN -->
        <div class="card animate-fade-in delay-3">
            <div class="card-title"><i class="fa-solid fa-user-graduate"></i> Mahasiswa Bimbingan Saya</div>
            <div class="card-subtitle">Daftar mahasiswa yang berada di bawah bimbingan Anda</div>

            <div class="search-info" id="searchInfo">
                <i class="fa-solid fa-filter"></i>
                <span>Menampilkan <strong id="countShown">0</strong> dari <strong id="countTotal">{{ count($mahasiswaBimbingan ?? []) }}</strong> mahasiswa (pencarian: "<span id="searchKeyword"></span>")</span>
            </div>

            @if(isset($mahasiswaBimbingan) && count($mahasiswaBimbingan) > 0)
                <div class="mhs-grid" id="mhsGrid">
                    @foreach($mahasiswaBimbingan as $mhs)
                        @php
                            $mhsPeserta = $mhs->peserta;
                            $sudahSelesai = $mhsPeserta->penyelesaianPkl ?? false;
                            $namaMhs = $mhsPeserta->user->name ?? '-';
                            $nimMhs = $mhsPeserta->user->username ?? '-';
                            $jurusanMhs = $mhsPeserta->jurusan ?? '-';
                        @endphp
                        <div class="mhs-card"
                             data-nama="{{ strtolower($namaMhs) }}"
                             data-nim="{{ strtolower($nimMhs) }}"
                             data-jurusan="{{ strtolower($jurusanMhs) }}">
                            <div class="mhs-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($namaMhs) }}&background=random&color=fff" alt="Mhs">
                            </div>
                            <div class="mhs-info">
                                <div class="mhs-name">{{ $namaMhs }}</div>
                                <div class="mhs-detail">
                                    {{ $nimMhs }} • {{ $jurusanMhs }}
                                </div>
                                @if($sudahSelesai)
                                    <span class="badge-status-pkl badge-selesai">✅ Selesai PKL</span>
                                @else
                                    <span class="badge-status-pkl badge-berjalan">🟡 Sedang Berjalan</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="empty-state" id="emptySearch" style="display: none;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <p>Tidak ada mahasiswa yang cocok dengan pencarian <strong id="emptyKeyword"></strong></p>
                </div>

                <div class="info-box">
                    <i class="fa-solid fa-info-circle"></i>
                    <div>
                        <strong>Info:</strong> Untuk kelola lebih detail, gunakan menu di sidebar — <strong>Validasi Jurnal</strong>, <strong>Absensi Mahasiswa</strong>, <strong>Kelola Tugas</strong>, dan <strong>Penilaian</strong>.
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-inbox"></i>
                    <p>Belum ada mahasiswa bimbingan untuk saat ini.</p>
                </div>
            @endif
        </div>

    </main>
</div>

<script>
    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ==========================================
    // FILTER MAHASISWA BIMBINGAN (Search dari Topbar)
    // ==========================================
    function filterMahasiswa() {
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('#mhsGrid .mhs-card');
        const infoBox = document.getElementById('searchInfo');
        const emptyState = document.getElementById('emptySearch');
        const countShown = document.getElementById('countShown');
        const countTotal = document.getElementById('countTotal');
        const searchKeyword = document.getElementById('searchKeyword');
        const emptyKeyword = document.getElementById('emptyKeyword');

        if (!cards.length) return;

        let visible = 0;

        cards.forEach(card => {
            const nama = card.dataset.nama || '';
            const nim = card.dataset.nim || '';
            const jurusan = card.dataset.jurusan || '';

            const match = !searchVal ||
                nama.includes(searchVal) ||
                nim.includes(searchVal) ||
                jurusan.includes(searchVal);

            if (match) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        // Update info box
        if (searchVal) {
            infoBox.classList.add('active');
            countShown.textContent = visible;
            countTotal.textContent = cards.length;
            searchKeyword.textContent = escapeHtml(searchVal);

            if (visible === 0) {
                emptyState.style.display = 'block';
                emptyKeyword.textContent = '"' + escapeHtml(searchVal) + '"';
            } else {
                emptyState.style.display = 'none';
            }
        } else {
            infoBox.classList.remove('active');
            emptyState.style.display = 'none';
        }
    }
</script>

</body>
</html>