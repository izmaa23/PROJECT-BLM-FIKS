<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Saya - SIPAK KPU</title>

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

        /* ANIMASI */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes rowFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; opacity: 0; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }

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
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s ease;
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

        /* MAIN */
        .main {
            margin-left: 250px;
            flex: 1;
            padding: 25px 30px;
            transition: margin-left 0.3s ease;
            width: calc(100% - 250px);
        }

        /* TOPBAR (sama seperti Dashboard) */
        .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; gap: 20px; }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px; pointer-events: none;
        }
        .search-wrapper input {
            width: 100%; padding: 11px 15px 11px 40px; border: 1px solid var(--border-color);
            border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s; background: white;
        }
        .search-wrapper input:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201,28,28,0.08); }
        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .topbar-right .profile-info { text-align: right; }
        .topbar-right .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .topbar-right .profile-info span { font-size: 10px; color: var(--text-muted); }
        .topbar-right .profile-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; }
        .topbar-right .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* PAGE HEADER */
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; flex-wrap: wrap; gap: 15px;
        }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }

        /* BUTTONS */
        .btn-group { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-add, .btn-export {
            color: white; border: none; padding: 11px 18px; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; gap: 8px;
            transition: background 0.2s; font-family: 'Inter', sans-serif;
        }
        .btn-add { background: var(--primary-red); }
        .btn-add:hover { background: #a31515; }
        .btn-add:disabled { background: #cbd5e1; cursor: not-allowed; }
        .btn-add-masuk { background: #10b981 !important; }
        .btn-add-masuk:hover { background: #059669 !important; }
        .btn-add-pulang { background: #2563eb !important; }
        .btn-add-pulang:hover { background: #1d4ed8 !important; }
        .btn-export { background: #10b981; }
        .btn-export:hover { background: #059669; }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card {
            background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px;
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .stat-details h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* INFO BANNER */
        .info-banner {
            background: var(--blue-bg); color: var(--blue-text);
            padding: 14px 20px; border-radius: 10px; margin-bottom: 20px;
            font-size: 13px; display: flex; align-items: center; gap: 12px;
            border-left: 4px solid var(--blue-text);
        }
        .info-banner i { font-size: 18px; }

        /* FILTER */
        .filter-bar {
            background: white; border: 1px solid var(--border-color);
            border-radius: 10px; padding: 18px 20px; margin-bottom: 20px;
            display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;
        }
        .filter-group { flex: 1; min-width: 180px; }
        .filter-group label {
            display: block; font-size: 11px; font-weight: 600;
            color: var(--text-muted); text-transform: uppercase;
            letter-spacing: 0.3px; margin-bottom: 6px;
        }
        .filter-control {
            width: 100%; padding: 10px 12px;
            border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif;
            outline: none; background: white; cursor: pointer;
            transition: border-color 0.2s;
        }
        .filter-control:focus { border-color: var(--primary-red); }
        .btn-reset {
            background: #f1f5f9; color: var(--text-dark);
            border: 1px solid var(--border-color);
            padding: 10px 18px; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; gap: 6px;
            transition: all 0.2s; font-family: 'Inter', sans-serif;
            height: 40px;
        }
        .btn-reset:hover { background: #e2e8f0; }

        /* TABLE */
        .table-container { background: white; border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 800px; }
        th {
            background: #f8fafc; color: var(--text-muted); text-align: left;
            padding: 16px 20px; font-weight: 600;
            border-bottom: 1px solid var(--border-color); white-space: nowrap;
        }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }

        #table-body tr { animation: rowFadeIn 0.4s ease-out forwards; opacity: 0; }
        #table-body tr:nth-child(1)   { animation-delay: 0.05s; }
        #table-body tr:nth-child(2)   { animation-delay: 0.10s; }
        #table-body tr:nth-child(3)   { animation-delay: 0.15s; }
        #table-body tr:nth-child(4)   { animation-delay: 0.20s; }
        #table-body tr:nth-child(5)   { animation-delay: 0.25s; }
        #table-body tr:nth-child(n+6) { animation-delay: 0.30s; }

        .badge-status {
            padding: 6px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 600;
            display: inline-block; min-width: 70px; text-align: center;
        }
        .status-hadir { background: var(--green-bg); color: var(--green-text); }
        .status-izin { background: var(--blue-bg); color: var(--blue-text); }
        .status-sakit { background: var(--yellow-bg); color: var(--yellow-text); }

        .jam-badge {
            display: inline-block; padding: 5px 10px; border-radius: 6px;
            font-size: 11px; font-weight: 600; font-family: 'Courier New', monospace;
        }
        .jam-masuk { background: #f0fdf4; color: #16a34a; }
        .jam-pulang { background: #eff6ff; color: #2563eb; }
        .jam-kosong { color: var(--text-muted); font-style: italic; }

        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }
        .empty-state p { font-size: 13.5px; }

        /* TOMBOL IZIN / SAKIT */
        .btn-izin { background: #f59e0b; }
        .btn-izin:hover { background: #d97706; }

        /* MODAL */
        .modal {
            display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px);
            align-items: center; justify-content: center; padding: 20px;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white; border-radius: 12px; width: 100%; max-width: 500px;
            padding: 25px; max-height: 90vh; overflow-y: auto;
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;
        }
        .modal-header h2 { font-size: 18px; font-weight: 700; }
        .close-modal { font-size: 24px; cursor: pointer; color: var(--text-muted); border: none; background: none; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none; background: white;
        }
        .form-control:focus { border-color: var(--primary-red); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-hint { font-size: 11px; color: var(--text-muted); margin-top: 5px; }
        .modal-footer {
            display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;
            border-top: 1px solid var(--border-color); padding-top: 15px;
        }
        .btn-cancel {
            background: #f1f5f9; color: var(--text-dark); border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }
        .btn-save {
            background: var(--primary-red); color: white; border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }
        .btn-save:hover { background: #a31515; }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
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
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-group { min-width: 100%; }
            .btn-reset { width: 100%; justify-content: center; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .btn-group { width: 100%; flex-direction: column; }
            .btn-add, .btn-export { width: 100%; justify-content: center; }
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
            'searchPlaceholder' => 'Cari status atau keterangan...',
            'searchOnkeyup' => 'renderTable()'
        ])

        {{-- PAGE HEADER --}}
        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Absensi Saya</h1>
                <p>Absen masuk mulai jam 08:00 WIB & absen pulang mulai jam 16:00 WIB (Senin - Jumat).</p>
            </div>

            <div class="btn-group">
                <button type="button" class="btn-export" onclick="exportCSV()">
                    <i class="fa-solid fa-file-excel"></i> Export
                </button>

                {{-- Ajukan izin / sakit (hanya kalau hari ini belum ada catatan absensi) --}}
                @if(!empty($bisaAjukanIzin))
                    <button type="button" class="btn-add btn-izin" onclick="openModalIzin()">
                        <i class="fa-solid fa-envelope"></i> Ajukan Izin / Sakit
                    </button>
                @endif

                {{-- 1. Sudah selesai PKL --}}
                @if(isset($peserta) && $peserta->penyelesaianPkl)
                    <button type="button" class="btn-add" disabled>
                        <i class="fa-solid fa-flag-checkered"></i> PKL Sudah Selesai
                    </button>

                {{-- 1b. Hari ini tercatat izin / sakit --}}
                @elseif(isset($absenHariIni) && $absenHariIni && in_array($absenHariIni->status, ['izin', 'sakit']))
                    <button type="button" class="btn-add" disabled>
                        <i class="fa-solid fa-circle-check"></i> Tercatat {{ ucfirst($absenHariIni->status) }} Hari Ini
                    </button>

                {{-- 2. Bisa absen masuk (jam >= 08:00, belum absen masuk hari ini) --}}
                @elseif(isset($bisaAbsenMasuk) && $bisaAbsenMasuk)
                    <form action="{{ url('/peserta/absensi') }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="jenis" value="masuk">
                        <button type="submit" class="btn-add btn-add-masuk" onclick="return confirm('Absen MASUK sekarang?')">
                            <i class="fa-solid fa-right-to-bracket"></i> Absen Masuk
                        </button>
                    </form>

                {{-- 3. Bisa absen pulang (jam >= 16:00, sudah masuk, belum pulang) --}}
                @elseif(isset($bisaAbsenPulang) && $bisaAbsenPulang)
                    <form action="{{ url('/peserta/absensi') }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="jenis" value="pulang">
                        <button type="submit" class="btn-add btn-add-pulang" onclick="return confirm('Absen PULANG sekarang?')">
                            <i class="fa-solid fa-right-from-bracket"></i> Absen Pulang
                        </button>
                    </form>

                {{-- 4. Sudah absen lengkap (masuk & pulang) --}}
                @elseif(isset($absenHariIni) && $absenHariIni && $absenHariIni->jam_masuk && $absenHariIni->jam_pulang)
                    <button type="button" class="btn-add" disabled>
                        <i class="fa-solid fa-circle-check"></i> Absen Lengkap Hari Ini
                    </button>

                {{-- 5. Sudah masuk, menunggu jam pulang --}}
                @elseif(isset($absenHariIni) && $absenHariIni && $absenHariIni->jam_masuk)
                    <button type="button" class="btn-add" disabled>
                        <i class="fa-solid fa-clock"></i> Sudah Masuk — Pulang Mulai 16:00
                    </button>

                {{-- 6. Belum jam masuk (sebelum 08:00) --}}
                @else
                    <button type="button" class="btn-add" disabled>
                        <i class="fa-solid fa-clock"></i> Absen Masuk Mulai 08:00
                    </button>
                @endif
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="stats-grid animate-fade-in delay-1">
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-check"></i></div>
                <div class="stat-details">
                    <h3>{{ $absensis->where('status', 'hadir')->count() }}</h3>
                    <p>Hadir</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-envelope"></i></div>
                <div class="stat-details">
                    <h3>{{ $absensis->where('status', 'izin')->count() }}</h3>
                    <p>Izin</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-notes-medical"></i></div>
                <div class="stat-details">
                    <h3>{{ $absensis->where('status', 'sakit')->count() }}</h3>
                    <p>Sakit</p>
                </div>
            </div>
        </div>

        {{-- INFO ABSENSI HARI INI --}}
        @if(isset($absenHariIni) && $absenHariIni)
            <div class="info-banner animate-fade-in">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <strong>Absensi Hari Ini:</strong>
                    @if(in_array($absenHariIni->status, ['izin', 'sakit']))
                        Tercatat {{ ucfirst($absenHariIni->status) }}
                        @if($absenHariIni->keterangan)
                            — {{ $absenHariIni->keterangan }}
                        @endif
                    @else
                        @if($absenHariIni->jam_masuk)
                            Masuk {{ \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') }} WIB
                        @else
                            Belum absen masuk
                        @endif
                        —
                        @if($absenHariIni->jam_pulang)
                            Pulang {{ \Carbon\Carbon::parse($absenHariIni->jam_pulang)->format('H:i') }} WIB
                        @else
                            Belum absen pulang
                        @endif
                    @endif
                </div>
            </div>
        @endif

        {{-- FILTER --}}
        <div class="filter-bar animate-fade-in delay-2">
            <div class="filter-group">
                <label for="filter-bulan">Bulan</label>
                <select id="filter-bulan" class="filter-control" onchange="renderTable()">
                    <option value="">Semua Bulan</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter-status">Status</label>
                <select id="filter-status" class="filter-control" onchange="renderTable()">
                    <option value="">Semua Status</option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            <button type="button" class="btn-reset" onclick="resetFilter()">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>
        </div>

        {{-- TABEL --}}
        <div class="table-container animate-fade-in delay-2">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
        </div>

    </main>
</div>

{{-- MODAL AJUKAN IZIN / SAKIT --}}
@if(!empty($bisaAjukanIzin))
<div class="modal" id="modalIzin">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ajukan Izin / Sakit</h2>
            <button type="button" class="close-modal" onclick="closeModalIzin()">&times;</button>
        </div>
        <form action="{{ url('/peserta/absensi') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="izin-jenis">Status <span style="color: red;">*</span></label>
                <select name="jenis" id="izin-jenis" class="form-control" required>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            <div class="form-group">
                <label for="izin-keterangan">Alasan <span style="color: red;">*</span></label>
                <textarea name="keterangan" id="izin-keterangan" class="form-control" required minlength="5" maxlength="255"
                    placeholder="Contoh: Demam sejak semalam, istirahat di rumah."></textarea>
                <div class="form-hint">Minimal 5 karakter. Pengajuan hanya berlaku untuk hari ini dan tidak bisa diubah setelah dikirim.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModalIzin()">Batal</button>
                <button type="submit" class="btn-save" onclick="return confirm('Kirim pengajuan untuk hari ini?')">Kirim</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
        <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> {{ session('success') }}
    </div>
    <script>setTimeout(() => { const n = document.getElementById('notif-success'); if (n) n.style.display = 'none'; }, 5000);</script>
@endif
@if(session('error'))
    <div id="notif-error" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fef2f2; color: #dc2626; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
        <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> {{ session('error') }}
    </div>
    <script>setTimeout(() => { const n = document.getElementById('notif-error'); if (n) n.style.display = 'none'; }, 5000);</script>
@endif

<script>
    const dataAbsensi = @json($absensis ?? []);
    const namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    /* ---------- Helper ---------- */
    function capitalize(text) {
        if (!text) return '-';
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    function parseTanggal(tgl) {
        // Ambil bagian yyyy-mm-dd saja supaya aman dari masalah timezone
        return new Date(String(tgl).substring(0, 10) + 'T00:00:00');
    }

    function formatBulan(yyyymm) {
        if (!yyyymm) return '';
        const [year, month] = yyyymm.split('-');
        return namaBulan[parseInt(month, 10) - 1] + ' ' + year;
    }

    function formatTanggal(tgl) {
        if (!tgl) return '-';
        return parseTanggal(tgl).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function formatHari(tgl) {
        if (!tgl) return '-';
        return parseTanggal(tgl).toLocaleDateString('id-ID', { weekday: 'long' });
    }

    function formatJam(jam) {
        return jam ? jam.substring(0, 5) : null;
    }

    function getBadgeClass(status) {
        const map = { hadir: 'status-hadir', izin: 'status-izin', sakit: 'status-sakit' };
        return map[status] || '';
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function csvCell(value) {
        return '"' + String(value ?? '-').replace(/"/g, '""') + '"';
    }

    /* ---------- Filter ---------- */
    function populateFilters() {
        const bulanSet = new Set();
        dataAbsensi.forEach(a => {
            if (a.tanggal) bulanSet.add(String(a.tanggal).substring(0, 7));
        });

        const selectBulan = document.getElementById('filter-bulan');
        Array.from(bulanSet).sort().reverse().forEach(bulan => {
            const opt = document.createElement('option');
            opt.value = bulan;
            opt.textContent = formatBulan(bulan);
            selectBulan.appendChild(opt);
        });
    }

    // Satu sumber data terfilter, dipakai oleh tabel dan export
    function getFilteredData() {
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();
        const filterBulan = document.getElementById('filter-bulan').value;
        const filterStatus = document.getElementById('filter-status').value;

        return dataAbsensi.filter(a => {
            if (filterBulan && !String(a.tanggal).startsWith(filterBulan)) return false;
            if (filterStatus && a.status !== filterStatus) return false;

            if (searchVal) {
                const status = (a.status || '').toLowerCase();
                const ket = (a.keterangan || '').toLowerCase();
                if (!status.includes(searchVal) && !ket.includes(searchVal)) return false;
            }
            return true;
        });
    }

    /* ---------- Render ---------- */
    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const filtered = getFilteredData();

        if (filtered.length === 0) {
            const pesan = dataAbsensi.length === 0
                ? 'Belum ada absensi. Klik tombol di kanan atas untuk mulai absen.'
                : 'Tidak ada absensi yang cocok dengan filter.';
            tableBody.innerHTML = `
                <tr><td colspan="7">
                    <div class="empty-state">
                        <i class="fa-solid fa-inbox"></i>
                        <p>${pesan}</p>
                    </div>
                </td></tr>`;
            return;
        }

        tableBody.innerHTML = filtered.map((a, i) => {
            const jamMasuk = formatJam(a.jam_masuk);
            const jamPulang = formatJam(a.jam_pulang);

            const cellMasuk = jamMasuk
                ? `<span class="jam-badge jam-masuk">${jamMasuk}</span>`
                : `<span class="jam-kosong">-</span>`;
            const cellPulang = jamPulang
                ? `<span class="jam-badge jam-pulang">${jamPulang}</span>`
                : `<span class="jam-kosong">-</span>`;

            return `
                <tr>
                    <td>${i + 1}</td>
                    <td>${formatTanggal(a.tanggal)}</td>
                    <td>${formatHari(a.tanggal)}</td>
                    <td>${cellMasuk}</td>
                    <td>${cellPulang}</td>
                    <td><span class="badge-status ${getBadgeClass(a.status)}">${capitalize(a.status)}</span></td>
                    <td>${escapeHtml(a.keterangan) || '-'}</td>
                </tr>`;
        }).join('');
    }

    function resetFilter() {
        document.getElementById('filter-bulan').value = '';
        document.getElementById('filter-status').value = '';
        const topbarSearch = document.getElementById('topbar-search');
        if (topbarSearch) topbarSearch.value = '';
        renderTable();
    }

    /* ---------- Export ---------- */
    function exportCSV() {
        const filtered = getFilteredData();

        if (filtered.length === 0) {
            alert('Tidak ada data untuk di-export');
            return;
        }

        const header = ['No', 'Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan'];
        const rows = filtered.map((a, i) => [
            i + 1,
            a.tanggal ? String(a.tanggal).substring(0, 10) : '-',
            formatHari(a.tanggal),
            formatJam(a.jam_masuk) || '-',
            formatJam(a.jam_pulang) || '-',
            capitalize(a.status),
            a.keterangan || '-'
        ].map(csvCell).join(','));

        const csv = [header.join(','), ...rows].join('\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `absensi_saya_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    /* ---------- Modal Izin / Sakit ---------- */
    function openModalIzin() {
        document.getElementById('modalIzin')?.classList.add('active');
    }

    function closeModalIzin() {
        document.getElementById('modalIzin')?.classList.remove('active');
    }

    window.addEventListener('click', (e) => {
        const modal = document.getElementById('modalIzin');
        if (modal && e.target === modal) closeModalIzin();
    });

    document.addEventListener('DOMContentLoaded', () => {
        populateFilters();
        renderTable();
    });
</script>

</body>
</html>