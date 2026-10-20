<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPAK KPU - Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-red: #c91c1c;
            --primary-red-hover: #a31515;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --white: #ffffff;
            
            --green-bg: #d1fae5;
            --green-text: #059669;
            --yellow-bg: #fef3c7;
            --yellow-text: #d97706;
            --blue-bg: #dbeafe;
            --blue-text: #2563eb;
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
        @keyframes growBar {
            from { transform: scaleY(0); }
            to { transform: scaleY(1); }
        }
        @keyframes fillDonut {
            from { transform: rotate(-90deg); }
            to { transform: rotate(0deg); }
        }
        @keyframes rowFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        .dashboard { display: flex; min-height: 100vh; }

        /* SIDEBAR */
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

        /* MAIN */
        .main {
            margin-left: 250px;
            flex: 1;
            padding: 25px 30px;
            transition: margin-left 0.3s ease;
            width: calc(100% - 250px);
        }

        /* ================================================== */
        /* TOPBAR (dari partial) - layout konsisten          */
        /* ================================================== */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; gap: 20px;
        }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i {
            position: absolute; left: 15px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px;
            transition: color 0.2s;
            pointer-events: none;
        }
        .search-wrapper:focus-within i { color: var(--primary-red); }
        .search-wrapper input {
            width: 100%;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 11px 15px 11px 40px;
            color: var(--text-dark);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .search-wrapper input:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201, 28, 28, 0.1); }

        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .topbar-right .profile-info { text-align: right; }
        .topbar-right .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .topbar-right .profile-info span { font-size: 10px; color: var(--text-muted); }
        .topbar-right .profile-avatar {
            width: 38px; height: 38px;
            border-radius: 50%; overflow: hidden;
            background: #e2e8f0;
        }
        .topbar-right .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* WELCOME */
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

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.08); }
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

        /* CONTENT ROW */
        .content-row {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 18px;
            margin-bottom: 20px;
        }
        .card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            transition: box-shadow 0.3s ease;
        }
        .card:hover { box-shadow: 0 10px 25px -15px rgba(0, 0, 0, 0.1); }
        .card-title { font-size: 16px; font-weight: 600; margin-bottom: 6px; color: var(--text-dark); }
        .card-subtitle { font-size: 11.5px; color: var(--text-muted); margin-bottom: 25px; }

        /* BAR CHART */
        .chart {
            height: 220px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            padding: 0 5px 50px;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }
        .bar-item {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            flex: 1;
            position: relative;
        }
        .bar-number {
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }
        .bar-container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }
        .bar {
            width: 26px;
            background: var(--primary-red);
            border-radius: 4px 4px 0 0;
            transform-origin: bottom;
            animation: growBar 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .bar-label {
            font-size: 8.5px;
            color: var(--text-muted);
            margin-top: 10px;
            text-align: center;
            position: absolute;
            bottom: -40px;
            width: 90px;
            white-space: normal;
            line-height: 1.2;
        }

        /* DONUT */
        .donut-area { display: flex; justify-content: center; align-items: center; margin: 15px 0 25px; position: relative; }
        .donut {
            width: 140px; height: 140px;
            border-radius: 50%;
            background: conic-gradient(#10b981 0deg 15deg, #dc2626 15deg 360deg);
            display: flex; justify-content: center; align-items: center;
            animation: fillDonut 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .donut-inner {
            width: 90px; height: 90px;
            border-radius: 50%;
            background: var(--white);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        }
        .donut-inner strong { font-size: 26px; font-weight: 700; color: var(--text-dark); }
        .donut-inner span { font-size: 9px; color: var(--text-muted); margin-top: 2px; font-weight: 500; }

        .status-list { list-style: none; }
        .status-list li { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; margin-bottom: 14px; font-weight: 500; }
        .status-name { display: flex; align-items: center; gap: 10px; color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; }
        .green { background: #10b981; }
        .red { background: #dc2626; }
        .status-list strong { color: var(--text-dark); font-weight: 600; }

        /* TABLE */
        .table-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; margin-bottom: 20px; }
        .see-all {
            background: #fef2f2; color: var(--primary-red);
            padding: 9px 16px; border-radius: 6px; font-size: 11.5px;
            font-weight: 600; text-decoration: none; white-space: nowrap;
            transition: all 0.2s ease; border: 1px solid #fecaca;
        }
        .see-all:hover { background: #fee2e2; border-color: #fca5a5; }

        .table-wrapper { width: 100%; overflow-x: auto; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 800px; }
        th {
            background: #fdf2f8; color: var(--text-dark);
            padding: 14px 16px; text-align: left;
            font-size: 11.5px; font-weight: 600;
            border-bottom: 1px solid var(--border-color);
        }
        td { padding: 16px; border-bottom: 1px solid var(--border-color); color: var(--text-muted); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr { transition: background 0.2s ease; }
        tr:hover { background: #f8fafc; }
        td:nth-child(1), td:nth-child(2) { color: var(--text-dark); font-weight: 600; }

        #table-body tr {
            animation: rowFadeIn 0.35s ease-out forwards;
            opacity: 0;
        }
        #table-body tr:nth-child(1) { animation-delay: 0.05s; }
        #table-body tr:nth-child(2) { animation-delay: 0.10s; }
        #table-body tr:nth-child(3) { animation-delay: 0.15s; }
        #table-body tr:nth-child(4) { animation-delay: 0.20s; }
        #table-body tr:nth-child(5) { animation-delay: 0.25s; }
        #table-body tr:nth-child(n+6) { animation-delay: 0.30s; }

        .badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 10px; font-weight: 600; text-align: center; min-width: 80px; }
        .badge-active { background: var(--green-bg); color: var(--green-text); }
        .badge-pending { background: var(--yellow-bg); color: var(--yellow-text); }
        .badge-done { background: var(--blue-bg); color: var(--blue-text); }

        .detail {
            background: #fef2f2; color: var(--primary-red);
            border: 1px solid #fecaca; padding: 7px 14px;
            border-radius: 6px; font-size: 10.5px; font-weight: 600;
            cursor: pointer; transition: all 0.2s ease;
        }
        .detail:hover { background: var(--primary-red); color: var(--white); border-color: var(--primary-red); }

        /* SEARCH EMPTY STATE */
        .search-empty {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }
        .search-empty i {
            font-size: 40px;
            opacity: 0.3;
            display: block;
            margin-bottom: 12px;
        }
        .search-empty p { font-size: 13.5px; }
        .search-empty strong { color: var(--primary-red); }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .content-row { grid-template-columns: 1fr; }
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
            .main { padding: 15px; }
            .topbar { flex-direction: column; align-items: stretch; }
            .search-wrapper { max-width: 100%; width: 100%; }
            .topbar-right { justify-content: space-between; }
            .welcome { flex-direction: column; align-items: flex-start; padding: 20px; }
            .date { width: 100%; justify-content: center; }
            .stats { grid-template-columns: 1fr; }
            .table-header { flex-direction: column; }
            .see-all { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<div class="dashboard">

    @include('partials.sidebar')

    <main class="main">

        {{-- TOPBAR --}}
        @include('partials.topbar', [
            'searchId' => 'search-input',
            'searchPlaceholder' => 'Cari nama, universitas, divisi, atau mentor...',
            'searchOnkeyup' => 'renderTable()'
        ])

        <!-- WELCOME BANNER -->
        <div class="welcome animate-fade-in delay-1">
            <div>
                <h2>Selamat Datang di SIPAK KPU KOTA TASIKMALAYA</h2>
                <p>Sistem monitoring pengelolaan mahasiswa PKL/magang KPU</p>
            </div>
            <div class="date">
                <i class="fa-regular fa-calendar"></i>
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="stats animate-fade-in delay-2">
            <div class="stat-card">
                <p>Total Mahasiswa PKL</p>
                <h3>{{ $totalMahasiswa }}</h3>
                <div class="stat-icon icon-red"><i class="fa-solid fa-folder-open"></i></div>
            </div>
            <div class="stat-card">
                <p>Mahasiswa Aktif</p>
                <h3>{{ $totalAktif }}</h3>
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="stat-card">
                <p>Tugas Selesai</p>
                <h3>0</h3>
                <div class="stat-icon icon-red"><i class="fa-solid fa-clipboard-check"></i></div>
            </div>
            <div class="stat-card">
                <p>Jurnal Tervalidasi</p>
                <h3>0</h3>
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
            </div>
        </div>

        <!-- CHARTS & STATUS -->
        <div class="content-row animate-fade-in delay-3">

            <div class="card">
                <div class="card-title">Jumlah Mahasiswa PKL per Divisi</div>
                <div class="card-subtitle">Distribusi mahasiswa PKL berdasarkan divisi penempatan</div>

                <div class="chart">
                    @php
                        $maxCount = $divisis->max('penempatans_count') ?: 1;
                    @endphp
                    @forelse($divisis as $div)
                        <div class="bar-item">
                            <span class="bar-number">{{ $div->penempatans_count }}</span>
                            <div class="bar-container">
                                <div class="bar" style="height: {{ $div->penempatans_count > 0 ? max(15, ($div->penempatans_count / $maxCount) * 100) : 5 }}%;"></div>
                            </div>
                            <span class="bar-label">{{ $div->nama_divisi }}</span>
                        </div>
                    @empty
                        <p style="text-align: center; width: 100%; color: #94a3b8;">Belum ada data divisi</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-title">Status Kehadiran Mahasiswa</div>
                <div class="card-subtitle">Proporsi kehadiran mahasiswa PKL berdasarkan status absensi</div>

                @php
                    $persenAktif = $totalMahasiswa > 0 ? ($totalAktif / $totalMahasiswa) * 360 : 0;
                @endphp
                <div class="donut-area">
                    <div class="donut" style="background: conic-gradient(#10b981 0deg {{ $persenAktif }}deg, #dc2626 {{ $persenAktif }}deg 360deg);">
                        <div class="donut-inner">
                            <strong>{{ $totalMahasiswa }}</strong>
                            <span>Mahasiswa</span>
                        </div>
                    </div>
                </div>

                <ul class="status-list">
                    <li>
                        <div class="status-name"><span class="dot green"></span> Aktif</div>
                        <strong>{{ $totalAktif }} Mahasiswa</strong>
                    </li>
                    <li>
                        <div class="status-name"><span class="dot red"></span> Selesai</div>
                        <strong>{{ $totalMahasiswa - $totalAktif }} Mahasiswa</strong>
                    </li>
                </ul>
            </div>
        </div>

        <!-- DATA MAHASISWA TABLE -->
        <div class="card animate-fade-in delay-4">
            <div class="table-header">
                <div>
                    <div class="card-title">Data Mahasiswa PKL Terbaru</div>
                    <div class="card-subtitle" id="table-subtitle">Daftar mahasiswa PKL aktif yang terdaftar di SIPAK KPU</div>
                </div>
                <a href="{{ url('/data-mahasiswa') }}" class="see-all">Lihat Semua Mahasiswa</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Universitas</th>
                            <th>Divisi / Subbagian</th>
                            <th>Mentor</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    const dataMahasiswa = @json($mahasiswaTerbaru ?? []);

    function getBadgeClass(status) {
        if (status === 'Aktif') return 'badge-active';
        if (status === 'Menunggu') return 'badge-pending';
        if (status === 'Selesai') return 'badge-done';
        return 'badge-active';
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const subtitle = document.getElementById('table-subtitle');
        const searchVal = (document.getElementById('search-input')?.value || '').toLowerCase().trim();

        let html = '';
        let countShown = 0;

        if (!dataMahasiswa || dataMahasiswa.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="7">
                <div class="search-empty">
                    <i class="fa-solid fa-database"></i>
                    <p>Belum ada data mahasiswa</p>
                </div>
            </td></tr>`;
            subtitle.innerText = 'Daftar mahasiswa PKL aktif yang terdaftar di SIPAK KPU';
            return;
        }

        dataMahasiswa.forEach((mhs) => {
            const nama = mhs.user?.name || '-';
            const universitas = mhs.asal_instansi || '-';
            const divisi = mhs.penempatan?.divisi?.nama_divisi
                        || mhs.penempatan?.subbagian?.nama_subbagian || '-';
            const mentor = mhs.penempatan?.mentor?.user?.name || '-';

            if (searchVal) {
                const matchNama = nama.toLowerCase().includes(searchVal);
                const matchUniv = universitas.toLowerCase().includes(searchVal);
                const matchDivisi = divisi.toLowerCase().includes(searchVal);
                const matchMentor = mentor.toLowerCase().includes(searchVal);

                if (!matchNama && !matchUniv && !matchDivisi && !matchMentor) {
                    return;
                }
            }

            countShown++;

            const isSelesai = (mhs.penyelesaian_pkl != null) || (mhs.penyelesaianPkl != null);
            const status = isSelesai ? 'Selesai' : 'Aktif';

            html += `
                <tr>
                    <td>${countShown}</td>
                    <td>${escapeHtml(nama)}</td>
                    <td>${escapeHtml(universitas)}</td>
                    <td>${escapeHtml(divisi)}</td>
                    <td>${escapeHtml(mentor)}</td>
                    <td><span class="badge ${getBadgeClass(status)}">${status}</span></td>
                    <td><button class="detail">Detail</button></td>
                </tr>
            `;
        });

        if (html === '') {
            tableBody.innerHTML = `<tr><td colspan="7">
                <div class="search-empty">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <p>Tidak ada mahasiswa yang cocok dengan pencarian <strong>"${escapeHtml(searchVal)}"</strong></p>
                </div>
            </td></tr>`;
            subtitle.innerHTML = `Menampilkan <strong>0</strong> dari ${dataMahasiswa.length} mahasiswa`;
            return;
        }

        tableBody.innerHTML = html;

        if (searchVal) {
            subtitle.innerHTML = `Menampilkan <strong>${countShown}</strong> dari ${dataMahasiswa.length} mahasiswa (pencarian: "${escapeHtml(searchVal)}")`;
        } else {
            subtitle.innerText = 'Daftar mahasiswa PKL aktif yang terdaftar di SIPAK KPU';
        }
    }

    document.addEventListener('DOMContentLoaded', renderTable);
</script>

</body>
</html>