<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mentor - SIPAK KPU</title>
    
    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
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

        /* HEADER */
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
        .filter-select {
            padding: 10px 15px; border: 1px solid var(--border-color);
            border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;
            color: var(--text-dark); outline: none; background: var(--white);
            min-width: 150px; cursor: pointer;
        }
        .btn-filter {
            background: var(--primary-red); color: white; border: none;
            padding: 10px 20px; border-radius: 6px; font-size: 13px;
            font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;
        }

        /* TABLE */
        .table-container {
            background: var(--white); border: 1px solid var(--border-color);
            border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .table-wrapper { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 900px; }
        th {
            background: #f8fafc; color: var(--text-muted); font-weight: 600;
            text-align: left; padding: 16px 20px; border-bottom: 1px solid var(--border-color); white-space: nowrap;
        }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); color: var(--text-dark); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }

        .mentor-info { display: flex; align-items: center; gap: 12px; }
        .mentor-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            overflow: hidden; background: #e2e8f0; flex-shrink: 0;
        }
        .mentor-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .mentor-name { font-weight: 600; color: var(--text-dark); margin-bottom: 3px; }
        .mentor-jabatan { font-size: 10.5px; color: var(--text-muted); font-weight: 400; }

        .badge-status {
            padding: 6px 12px; border-radius: 20px; font-size: 10.5px;
            font-weight: 600; display: inline-block; text-align: center; min-width: 80px;
        }
        .status-aktif { background: var(--green-bg); color: var(--green-text); }
        .status-cuti { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-nonaktif { background: #fee2e2; color: #dc2626; }

        .action-buttons { display: flex; gap: 10px; }
        .action-buttons button {
            background: none; border: none; cursor: pointer;
            font-size: 14px; padding: 5px; border-radius: 4px; transition: background 0.2s;
        }
        .btn-view { color: #3b82f6; }
        .btn-view:hover { background: #eff6ff; }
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
        .pagination-controls { display: flex; gap: 5px; }
        .pagination-controls button {
            width: 32px; height: 32px; border: 1px solid var(--border-color);
            background: var(--white); border-radius: 6px; font-size: 12.5px;
            font-weight: 500; color: var(--text-dark); cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .pagination-controls button:hover { background: #f8fafc; }
        .pagination-controls button.active {
            background: var(--primary-red); color: white; border-color: var(--primary-red);
        }

        /* ==================================================
           MODAL FORM
        ================================================== */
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
            max-width: 550px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeInUp 0.3s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }
        .modal-header h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }
        .close-modal {
            font-size: 24px;
            cursor: pointer;
            color: var(--text-muted);
            border: none;
            background: none;
        }
        .close-modal:hover { color: var(--primary-red); }

        .form-group { margin-bottom: 15px; }
        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-dark);
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-control:focus { border-color: var(--primary-red); }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            border-top: 1px solid var(--border-color);
            padding-top: 15px;
        }
        .btn-cancel {
            background: #f1f5f9;
            color: var(--text-dark);
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-save {
            background: var(--primary-red);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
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
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-search { width: 100%; }
            .filter-select { width: 100%; }
            .btn-filter { width: 100%; justify-content: center; }
            .pagination { flex-direction: column; gap: 15px; align-items: flex-start; }
            .pagination-controls { width: 100%; justify-content: center; }
            .topbar { flex-direction: column; align-items: flex-start; }
            .search-wrapper { max-width: 100%; width: 100%; }
            .topbar-right { width: 100%; justify-content: space-between; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR (Partial) -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar animate-fade-in">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari mentor, NIP, atau divisi...">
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
                <h1>Data Mentor</h1>
                <p>Kelola data mentor yang membimbing mahasiswa PKL di KPU.</p>
            </div>
            <button class="btn-add" onclick="openModalTambah()">
                <i class="fa-solid fa-plus"></i> Tambah Mentor
            </button>
        </div>

        <!-- STATISTIK CARDS -->
        <div class="stats-grid animate-fade-in delay-1">
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-user-tie"></i></div>
                <div class="stat-details">
                    <h3 id="stat-total">0</h3>
                    <p>Total Mentor</p>
                    <span>Mentor terdaftar</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-details">
                    <h3 id="stat-aktif">0</h3>
                    <p>Mentor Aktif</p>
                    <span>Sedang membimbing PKL</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-mug-hot"></i></div>
                <div class="stat-details">
                    <h3 id="stat-cuti">0</h3>
                    <p>Mentor Cuti</p>
                    <span>Sedang tidak aktif</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-user-group"></i></div>
                <div class="stat-details">
                    <h3 id="stat-bimbingan">0</h3>
                    <p>Total Bimbingan</p>
                    <span>Mahasiswa dibimbing</span>
                </div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar animate-fade-in delay-2">
            <div class="filter-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="search-input" placeholder="Cari nama, NIP, atau divisi..." onkeyup="renderTable()">
            </div>
            <select class="filter-select">
                <option>Semua Divisi</option>
                <option>Subbagian Teknis dan Hukum</option>
                <option>Divisi Hukum & SDM</option>
                <option>Divisi Teknis Penyelenggaraan</option>
                <option>Subbagian Umum & Keuangan</option>
            </select>
            <select class="filter-select">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Cuti</option>
                <option>Non-Aktif</option>
            </select>
            <button class="btn-filter">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </div>

        <!-- TABLE -->
        <div class="table-container animate-fade-in delay-2">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mentor</th>
                            <th>NIP / NIDN</th>
                            <th>Jabatan</th>
                            <th>Divisi / Subbagian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <!-- Data akan di-render oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="pagination">
                <div class="pagination-info" id="pagination-info">
                    Menampilkan 0 dari 0 data
                </div>
                <div class="pagination-controls">
                    <button><i class="fa-solid fa-chevron-left"></i></button>
                    <button class="active">1</button>
                    <button><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ==================================================
     MODAL FORM TAMBAH / EDIT MENTOR
================================================== -->
<div class="modal" id="modalForm">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Tambah Mentor</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form id="formMentor" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group">
                <label>Nama Lengkap & Gelar</label>
                <input type="text" name="nama" id="input-nama" class="form-control" required placeholder="Contoh: Rini Setio Lestari, S.IP">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NIP / NIDN (untuk login)</label>
                    <input type="text" name="nip" id="input-nip" class="form-control" required placeholder="Contoh: 198501012010012001">
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" id="input-jabatan" class="form-control" required placeholder="Contoh: Kasubbag Teknis">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Divisi (opsional)</label>
                    <select name="divisi_id" id="input-divisi" class="form-control">
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisis ?? [] as $div)
                            <option value="{{ $div->id }}">{{ $div->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Subbagian (opsional)</label>
                    <select name="subbagian_id" id="input-subbagian" class="form-control">
                        <option value="">-- Pilih Subbagian --</option>
                        @foreach($subbagians ?? [] as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->nama_subbagian }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- FORM TERSEMBUNYI UNTUK HAPUS -->
<form id="formDelete" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="_method" value="DELETE">
</form>

<!-- NOTIFIKASI SUKSES -->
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

<!-- ==================================================
     JAVASCRIPT UNTUK DATA MENTOR (DARI DATABASE)
================================================== -->
<script>
    // Data dari database
    const dataMentor = @json($mentors ?? []);

    function getBadgeClass(status) {
        if (status === 'Aktif') return 'status-aktif';
        if (status === 'Cuti') return 'status-cuti';
        if (status === 'Non-Aktif') return 'status-nonaktif';
        return 'status-aktif';
    }

    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const searchVal = (document.getElementById('search-input')?.value || '').toLowerCase();
        let html = '';
        let nomor = 1;
        let countFilter = 0;

        if (!dataMentor || dataMentor.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fa-solid fa-database" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Belum ada data mentor di database.
            </td></tr>`;
            
            ['stat-total', 'stat-aktif', 'stat-cuti', 'stat-bimbingan'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerText = 0;
            });
            return;
        }

        dataMentor.forEach((mt, index) => {
            const nama = mt.user?.name || '-';
            
            if (searchVal && !nama.toLowerCase().includes(searchVal) && 
                !(mt.nip || '').toLowerCase().includes(searchVal)) return;
            
            countFilter++;
            
            const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(nama)}&background=random&color=fff&size=100`;
            const divisiNama = mt.divisi?.nama_divisi || mt.subbagian?.nama_subbagian || '-';
            const status = 'Aktif';
            const badgeClass = getBadgeClass(status);

            html += `
                <tr>
                    <td>${nomor++}</td>
                    <td>
                        <div class="mentor-info">
                            <div class="mentor-avatar">
                                <img src="${avatarUrl}" alt="${nama}">
                            </div>
                            <div>
                                <div class="mentor-name">${nama}</div>
                                <div class="mentor-jabatan">ID: ${mt.id}</div>
                            </div>
                        </div>
                    </td>
                    <td>${mt.nip || '-'}</td>
                    <td>${mt.jabatan || '-'}</td>
                    <td>${divisiNama}</td>
                    <td><span class="badge-status ${badgeClass}">${status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-edit" onclick="openModalEdit(${index})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="btn-delete" onclick="deleteMentor(${index})" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        if (html === '') {
            html = `<tr><td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">Data tidak ditemukan</td></tr>`;
        }

        tableBody.innerHTML = html;

        document.getElementById('stat-total').innerText = dataMentor.length;
        document.getElementById('stat-aktif').innerText = dataMentor.length;
        document.getElementById('stat-cuti').innerText = 0;
        document.getElementById('stat-bimbingan').innerText = 0;
        
        document.getElementById('pagination-info').innerText = 
            `Menampilkan 1 - ${countFilter} dari ${dataMentor.length} data`;
    }

    // ==========================================
    // MODAL TAMBAH
    // ==========================================
    function openModalTambah() {
        document.getElementById('modalTitle').innerText = 'Tambah Mentor';
        document.getElementById('formMentor').reset();
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('formMentor').action = '{{ url("/data-mentor") }}';
        document.getElementById('modalForm').classList.add('active');
    }

    // ==========================================
    // MODAL EDIT
    // ==========================================
    function openModalEdit(index) {
        const mt = dataMentor[index];
        
        document.getElementById('modalTitle').innerText = 'Edit Data Mentor';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('formMentor').action = `{{ url('/data-mentor') }}/${mt.id}`;
        
        document.getElementById('input-nama').value = mt.user?.name || '';
        document.getElementById('input-nip').value = mt.nip || '';
        document.getElementById('input-jabatan').value = mt.jabatan || '';
        document.getElementById('input-divisi').value = mt.divisi_id || '';
        document.getElementById('input-subbagian').value = mt.subbagian_id || '';
        
        document.getElementById('modalForm').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modalForm').classList.remove('active');
    }

    // ==========================================
    // HAPUS
    // ==========================================
    function deleteMentor(index) {
        const mt = dataMentor[index];
        const nama = mt.user?.name || 'mentor ini';
        
        if (confirm(`Yakin ingin menghapus data ${nama}?\n\nData akan dihapus permanen dari database.`)) {
            const form = document.getElementById('formDelete');
            form.action = `{{ url('/data-mentor') }}/${mt.id}`;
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