<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penempatan - SIPAK KPU</title>
    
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
            from { opacity: 0; transform: translateY(15px); }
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

        /* TOPBAR */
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

        /* HEADER PAGE */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .btn-add {
            background: var(--primary-red); color: white; border: none;
            padding: 11px 18px; border-radius: 6px; font-size: 13px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; gap: 8px;
            transition: background 0.2s ease;
        }
        .btn-add:hover { background: #a31515; }

        /* STATISTIK */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card {
            background: var(--white); border: 1px solid var(--border-color);
            border-radius: 10px; padding: 20px; display: flex; align-items: center;
            gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-details h3 { font-size: 24px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .stat-details span { font-size: 10px; color: var(--text-muted); }

        /* FILTER */
        .filter-bar {
            background: var(--white); border: 1px solid var(--border-color);
            border-radius: 10px; padding: 15px 20px; display: flex;
            align-items: center; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;
        }
        .filter-search { position: relative; flex: 1; min-width: 250px; }
        .filter-search i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px;
        }
        .filter-search input {
            width: 100%; padding: 10px 15px 10px 40px;
            border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
        }

        /* TABLE */
        .table-container {
            background: var(--white); border: 1px solid var(--border-color);
            border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .table-wrapper { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1000px; }
        th {
            background: #f8fafc; color: var(--text-muted); font-weight: 600;
            text-align: left; padding: 16px 20px; border-bottom: 1px solid var(--border-color); white-space: nowrap;
        }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); color: var(--text-dark); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }

        /* Student info */
        .student-info { display: flex; align-items: center; gap: 12px; }
        .student-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            overflow: hidden; background: #e2e8f0; flex-shrink: 0;
        }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-name { font-weight: 600; color: var(--text-dark); margin-bottom: 3px; }
        .student-nim { font-size: 10.5px; color: var(--text-muted); font-weight: 400; }

        /* Aksi */
        .action-buttons { display: flex; gap: 10px; }
        .action-buttons button {
            background: none; border: none; cursor: pointer;
            font-size: 14px; padding: 5px; border-radius: 4px; transition: background 0.2s;
        }
        .btn-edit { color: #3b82f6; }
        .btn-edit:hover { background: #eff6ff; }
        .btn-delete { color: #ef4444; }
        .btn-delete:hover { background: #fef2f2; }

        /* PAGINATION */
        .pagination {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px; background: var(--white); border-top: 1px solid var(--border-color);
        }
        .pagination-info { font-size: 12.5px; color: var(--text-muted); }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(2px);
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 100%;
            max-width: 600px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeInUp 0.3s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;
        }
        .modal-header h2 { font-size: 18px; font-weight: 700; color: var(--text-dark); }
        .close-modal { font-size: 24px; cursor: pointer; color: var(--text-muted); border: none; background: none; }
        .close-modal:hover { color: var(--primary-red); }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: var(--text-dark); }
        .form-control {
            width: 100%; padding: 10px 12px;
            border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif;
            outline: none; transition: border-color 0.2s;
            background: white;
        }
        .form-control:focus { border-color: var(--primary-red); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .modal-footer {
            display: flex; justify-content: flex-end; gap: 10px;
            margin-top: 25px; border-top: 1px solid var(--border-color); padding-top: 15px;
        }
        .btn-cancel {
            background: #f1f5f9; color: var(--text-dark); border: none;
            padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-save {
            background: var(--primary-red); color: white; border: none;
            padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-save:hover { background: #a31515; }

        /* RESPONSIVE */
        @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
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
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .btn-add { width: 100%; justify-content: center; }
            .topbar { flex-direction: column; align-items: flex-start; }
            .search-wrapper { max-width: 100%; width: 100%; }
            .topbar-right { width: 100%; justify-content: space-between; }
            .form-row { grid-template-columns: 1fr; }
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
                <input type="text" placeholder="Cari mahasiswa, mentor, atau divisi...">
            </div>
            <div class="topbar-right">
                <div class="notification">
                    <i class="fa-regular fa-bell"></i>
                    <span class="badge">4</span>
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

        <!-- HEADER PAGE -->
        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Data Penempatan</h1>
                <p>Kelola penempatan mahasiswa ke divisi dan mentor pembimbing.</p>
            </div>
            <button class="btn-add" onclick="openModalTambah()">
                <i class="fa-solid fa-plus"></i> Tambah Penempatan
            </button>
        </div>

        <!-- STATISTIK CARDS -->
        <div class="stats-grid animate-fade-in delay-1">
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-briefcase"></i></div>
                <div class="stat-details">
                    <h3>{{ $penempatans->count() }}</h3>
                    <p>Total Penempatan</p>
                    <span>Mahasiswa ditempatkan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-details">
                    <h3>{{ $pesertas->count() }}</h3>
                    <p>Belum Ditempatkan</p>
                    <span>Menunggu penempatan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-user-tie"></i></div>
                <div class="stat-details">
                    <h3>{{ $mentors->count() }}</h3>
                    <p>Total Mentor</p>
                    <span>Mentor tersedia</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-building"></i></div>
                <div class="stat-details">
                    <h3>{{ $divisis->count() + $subbagians->count() }}</h3>
                    <p>Divisi & Subbagian</p>
                    <span>Lokasi penempatan</span>
                </div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar animate-fade-in delay-2">
            <div class="filter-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="search-input" placeholder="Cari nama mahasiswa atau mentor..." onkeyup="renderTable()">
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-container animate-fade-in delay-2">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Divisi</th>
                            <th>Subbagian</th>
                            <th>Mentor</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <!-- Data dari database via JS -->
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <div class="pagination-info" id="pagination-info">
                    Menampilkan 0 dari 0 data
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ==================================================
     MODAL FORM TAMBAH / EDIT PENEMPATAN
================================================== -->
<div class="modal" id="modalForm">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Tambah Penempatan</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form id="formPenempatan" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group">
                <label>Mahasiswa <span style="color: var(--primary-red);">*</span></label>
                <select name="peserta_id" id="input-peserta" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <!-- Akan diisi oleh JS -->
                </select>
                <small style="color: var(--text-muted); font-size: 11px;">Hanya menampilkan mahasiswa yang belum ditempatkan.</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Divisi <span style="color: var(--primary-red);">*</span></label>
                    <select name="divisi_id" id="input-divisi" class="form-control" required>
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisis as $div)
                            <option value="{{ $div->id }}">{{ $div->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Subbagian <span style="color: var(--primary-red);">*</span></label>
                    <select name="subbagian_id" id="input-subbagian" class="form-control" required>
                        <option value="">-- Pilih Subbagian --</option>
                        @foreach($subbagians as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->nama_subbagian }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Mentor Pembimbing <span style="color: var(--primary-red);">*</span></label>
                <select name="mentor_id" id="input-mentor" class="form-control" required>
                    <option value="">-- Pilih Mentor --</option>
                    @foreach($mentors as $mt)
                        <option value="{{ $mt->id }}">{{ $mt->user->name ?? '-' }} ({{ $mt->jabatan ?? '-' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Mulai <span style="color: var(--primary-red);">*</span></label>
                    <input type="date" name="tanggal_mulai" id="input-tglMulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai <span style="color: var(--primary-red);">*</span></label>
                    <input type="date" name="tanggal_selesai" id="input-tglSelesai" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Penempatan</button>
            </div>
        </form>
    </div>
</div>

<!-- FORM HAPUS -->
<form id="formDelete" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="_method" value="DELETE">
</form>

<!-- NOTIFIKASI -->
@if(session('success'))
<div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
    {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        const notif = document.getElementById('notif-success');
        if (notif) notif.style.display = 'none';
    }, 4000);
</script>
@endif

@if(session('error'))
<div style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fef2f2; color: #dc2626; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
    {{ session('error') }}
</div>
@endif

<!-- ==================================================
     JAVASCRIPT
================================================== -->
<script>
    // Data dari database
    const dataPenempatan = @json($penempatans ?? []);
    const dataPesertaBelumDitempatkan = @json($pesertas ?? []);
    const dataSemuaPeserta = @json($semuaPeserta ?? []);

    // ==========================================
    // RENDER TABEL
    // ==========================================
    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const searchVal = (document.getElementById('search-input')?.value || '').toLowerCase();
        let html = '';
        let nomor = 1;
        let countFilter = 0;

        if (!dataPenempatan || dataPenempatan.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fa-solid fa-inbox" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Belum ada data penempatan. Klik "Tambah Penempatan" untuk menambahkan.
            </td></tr>`;
            document.getElementById('pagination-info').innerText = 'Menampilkan 0 dari 0 data';
            return;
        }

        dataPenempatan.forEach((p, index) => {
            const namaMhs = p.peserta?.user?.name || '-';
            const nimMhs = p.peserta?.user?.username || '-';
            const namaMentor = p.mentor?.user?.name || '-';
            
            // Filter
            if (searchVal && !namaMhs.toLowerCase().includes(searchVal) && 
                !namaMentor.toLowerCase().includes(searchVal)) return;
            
            countFilter++;
            
            const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(namaMhs)}&background=random&color=fff&size=100`;

            html += `
                <tr>
                    <td>${nomor++}</td>
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">
                                <img src="${avatarUrl}" alt="${namaMhs}">
                            </div>
                            <div>
                                <div class="student-name">${namaMhs}</div>
                                <div class="student-nim">${nimMhs}</div>
                            </div>
                        </div>
                    </td>
                    <td>${p.divisi?.nama_divisi || '-'}</td>
                    <td>${p.subbagian?.nama_subbagian || '-'}</td>
                    <td>${namaMentor}</td>
                    <td>${p.tanggal_mulai || '-'}</td>
                    <td>${p.tanggal_selesai || '-'}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-edit" onclick="openModalEdit(${index})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="btn-delete" onclick="deletePenempatan(${index})" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        if (html === '') {
            html = `<tr><td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">Data tidak ditemukan</td></tr>`;
        }

        tableBody.innerHTML = html;
        document.getElementById('pagination-info').innerText = 
            `Menampilkan 1 - ${countFilter} dari ${dataPenempatan.length} data`;
    }

    // ==========================================
    // MODAL TAMBAH
    // ==========================================
    function openModalTambah() {
        document.getElementById('modalTitle').innerText = 'Tambah Penempatan';
        document.getElementById('formPenempatan').reset();
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('formPenempatan').action = '{{ url("/data-penempatan") }}';
        
        // Isi dropdown peserta yang BELUM ditempatkan
        const select = document.getElementById('input-peserta');
        select.innerHTML = '<option value="">-- Pilih Mahasiswa --</option>';
        
        if (dataPesertaBelumDitempatkan.length === 0) {
            select.innerHTML = '<option value="">-- Semua mahasiswa sudah ditempatkan --</option>';
        } else {
            dataPesertaBelumDitempatkan.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = `${p.user?.name || '-'} (${p.user?.username || '-'}) - ${p.jurusan || '-'}`;
                select.appendChild(opt);
            });
        }
        
        // Default tanggal
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('input-tglMulai').value = today;
        
        document.getElementById('modalForm').classList.add('active');
    }

    // ==========================================
    // MODAL EDIT
    // ==========================================
    function openModalEdit(index) {
        const p = dataPenempatan[index];
        
        document.getElementById('modalTitle').innerText = 'Edit Penempatan';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('formPenempatan').action = `{{ url('/data-penempatan') }}/${p.id}`;
        
        // Isi dropdown peserta dengan SEMUA peserta (karena yang sudah ditempatkan harus tetap muncul saat edit)
        const select = document.getElementById('input-peserta');
        select.innerHTML = '<option value="">-- Pilih Mahasiswa --</option>';
        dataSemuaPeserta.forEach(ps => {
            const opt = document.createElement('option');
            opt.value = ps.id;
            opt.textContent = `${ps.user?.name || '-'} (${ps.user?.username || '-'}) - ${ps.jurusan || '-'}`;
            if (ps.id === p.peserta_id) opt.selected = true;
            select.appendChild(opt);
        });
        
        // Isi field lainnya
        document.getElementById('input-divisi').value = p.divisi_id || '';
        document.getElementById('input-subbagian').value = p.subbagian_id || '';
        document.getElementById('input-mentor').value = p.mentor_id || '';
        document.getElementById('input-tglMulai').value = p.tanggal_mulai || '';
        document.getElementById('input-tglSelesai').value = p.tanggal_selesai || '';
        
        document.getElementById('modalForm').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modalForm').classList.remove('active');
    }

    // ==========================================
    // HAPUS
    // ==========================================
    function deletePenempatan(index) {
        const p = dataPenempatan[index];
        const nama = p.peserta?.user?.name || 'penempatan ini';
        
        if (confirm(`Yakin ingin menghapus penempatan ${nama}?\n\nData akan dihapus permanen.`)) {
            const form = document.getElementById('formDelete');
            form.action = `{{ url('/data-penempatan') }}/${p.id}`;
            form.submit();
        }
    }

    // ==========================================
    // INISIALISASI
    // ==========================================
    document.addEventListener('DOMContentLoaded', renderTable);
    
    window.onclick = function(event) {
        const modal = document.getElementById('modalForm');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>