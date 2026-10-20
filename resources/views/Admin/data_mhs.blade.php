<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SIPAK KPU</title>
    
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
            --yellow-bg: #fef3c7;
            --yellow-text: #d97706;
            --purple-bg: #ede9fe;
            --purple-text: #7c3aed;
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

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes popIn { 0% { opacity: 0; transform: scale(0.9); } 60% { transform: scale(1.02); } 100% { opacity: 1; transform: scale(1); } }
        @keyframes rowFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .animate-fade-in { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .delay-1 { animation-delay: 0.05s; }
        .delay-2 { animation-delay: 0.15s; }
        .delay-3 { animation-delay: 0.25s; }
        .delay-4 { animation-delay: 0.35s; }

        #table-body tr {
            animation: rowFadeIn 0.4s ease-out forwards;
            opacity: 0;
        }
        #table-body tr:nth-child(1)  { animation-delay: 0.05s; }
        #table-body tr:nth-child(2)  { animation-delay: 0.10s; }
        #table-body tr:nth-child(3)  { animation-delay: 0.15s; }
        #table-body tr:nth-child(4)  { animation-delay: 0.20s; }
        #table-body tr:nth-child(5)  { animation-delay: 0.25s; }
        #table-body tr:nth-child(n+6) { animation-delay: 0.30s; }

        .dashboard { display: flex; min-height: 100vh; }

        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: 250px;
            background: var(--primary-red); color: var(--white);
            padding: 25px 20px; z-index: 1000; transition: all 0.3s ease;
            display: flex; flex-direction: column; overflow-y: auto; overflow-x: hidden;
        }
        .brand { margin-bottom: 35px; padding-left: 10px; }
        .brand h1 { font-size: 22px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 5px; }
        .brand p { font-size: 10px; line-height: 1.4; opacity: 0.8; font-weight: 400; }

        .menu { list-style: none; flex-grow: 1; }
        .menu li { margin-bottom: 6px; }
        .menu a { display: flex; align-items: center; position: relative; height: 42px; padding: 0 15px;
            color: rgba(255, 255, 255, 0.8); text-decoration: none; font-size: 13.5px; font-weight: 500;
            border-radius: 8px; transition: all 0.2s ease; white-space: nowrap; }
        .menu a::before { content: ""; width: 6px; height: 6px; background: rgba(255, 255, 255, 0.5);
            border-radius: 50%; margin-right: 12px; flex-shrink: 0; transition: all 0.2s ease; }
        .menu a:hover { background: rgba(255, 255, 255, 0.1); color: var(--white); }
        .menu a.active { background: rgba(255, 255, 255, 0.15); color: var(--white); font-weight: 600; }
        .menu a.active::before { width: 6px; height: 18px; border-radius: 4px; background: var(--white); }

        .admin-profile { margin-top: auto; padding: 15px; display: flex; align-items: center; gap: 12px;
            background: rgba(255, 255, 255, 0.1); border-radius: 10px; white-space: nowrap;
            cursor: pointer; transition: background 0.2s ease; text-decoration: none; color: inherit; }
        .admin-profile:hover { background: rgba(255, 255, 255, 0.15); }
        .admin-avatar { width: 38px; height: 38px; border-radius: 50%; background: #e2e8f0; overflow: hidden; flex-shrink: 0; }
        .admin-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .admin-profile strong { display: block; font-size: 12px; margin-bottom: 3px; color: var(--white); }
        .admin-profile span { font-size: 10px; color: rgba(255, 255, 255, 0.7); }

        .main { margin-left: 250px; flex: 1; padding: 25px 30px; transition: margin-left 0.3s ease; width: calc(100% - 250px); }

        .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; gap: 20px; }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px; pointer-events: none; }
        .search-wrapper input { width: 100%; padding: 11px 15px 11px 40px; border: 1px solid var(--border-color);
            border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s; background: var(--white); }
        .search-wrapper input:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201,28,28,0.08); }

        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .topbar-right .profile-info { text-align: right; }
        .topbar-right .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .topbar-right .profile-info span { font-size: 10px; color: var(--text-muted); }
        .topbar-right .profile-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; }
        .topbar-right .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .btn-add { background: var(--primary-red); color: white; border: none; padding: 11px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; gap: 8px; transition: all 0.25s ease; font-family: 'Inter', sans-serif; }
        .btn-add:hover { background: #a31515; transform: translateY(-2px); box-shadow: 0 8px 16px -6px rgba(201,28,28,0.5); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: var(--white); border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.25s ease; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px -10px rgba(0,0,0,0.12); border-color: #fecaca; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center;
            justify-content: center; font-size: 20px; flex-shrink: 0; transition: transform 0.25s ease; }
        .stat-card:hover .stat-icon { transform: scale(1.1) rotate(-5deg); }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-purple { background: #f3e8ff; color: #9333ea; }
        .stat-details h3 { font-size: 24px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .stat-details span { font-size: 10px; color: var(--text-muted); }

        .filter-bar { background: var(--white); border: 1px solid var(--border-color); border-radius: 10px;
            padding: 15px 20px; display: flex; align-items: center; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-search { position: relative; flex: 1; min-width: 250px; }
        .filter-search i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px; pointer-events: none; }
        .filter-search input { width: 100%; padding: 10px 15px 10px 40px; border: 1px solid var(--border-color);
            border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none; transition: border-color 0.2s; }
        .filter-search input:focus { border-color: var(--primary-red); }
        .filter-select { padding: 10px 15px; border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; color: var(--text-dark); outline: none;
            background: var(--white); min-width: 150px; cursor: pointer; }
        .btn-filter { background: var(--primary-red); color: white; border: none; padding: 10px 20px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; gap: 8px; transition: all 0.25s ease; font-family: 'Inter', sans-serif; }
        .btn-filter:hover { background: #a31515; transform: translateY(-2px); }

        .table-container { background: var(--white); border: 1px solid var(--border-color);
            border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .table-wrapper { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1100px; }
        th { background: #f8fafc; color: var(--text-muted); font-weight: 600; text-align: left;
            padding: 16px 20px; border-bottom: 1px solid var(--border-color); white-space: nowrap; }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); color: var(--text-dark); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }

        .student-info { display: flex; align-items: center; gap: 12px; }
        .student-avatar { width: 36px; height: 36px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-name { font-weight: 600; color: var(--text-dark); margin-bottom: 3px; }
        .student-mentor { font-size: 10.5px; color: var(--text-muted); font-weight: 400; }

        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 600;
            display: inline-block; text-align: center; min-width: 80px; }
        .status-aktif { background: var(--green-bg); color: var(--green-text); }
        .status-menunggu { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-selesai { background: var(--purple-bg); color: var(--purple-text); }

        .badge-jenis-peserta { display: inline-block; padding: 5px 12px; border-radius: 20px;
            font-size: 10.5px; font-weight: 600; white-space: nowrap; }
        .jenis-mahasiswa { background: #dbeafe; color: #2563eb; }
        .jenis-siswa { background: #fef3c7; color: #d97706; }

        .action-buttons { display: flex; gap: 10px; }
        .action-buttons button { background: none; border: none; cursor: pointer; font-size: 14px;
            padding: 6px; border-radius: 6px; transition: all 0.2s; }
        .btn-edit { color: #3b82f6; }
        .btn-edit:hover { background: #eff6ff; transform: scale(1.15); }
        .btn-delete { color: #ef4444; }
        .btn-delete:hover { background: #fef2f2; transform: scale(1.15); }

        .pagination { display: flex; justify-content: space-between; align-items: center; padding: 20px;
            background: var(--white); border-top: 1px solid var(--border-color); }
        .pagination-info { font-size: 12.5px; color: var(--text-muted); }
        .pagination-controls { display: flex; gap: 5px; }
        .pagination-controls button { width: 32px; height: 32px; border: 1px solid var(--border-color);
            background: var(--white); border-radius: 6px; font-size: 12.5px; font-weight: 500;
            color: var(--text-dark); cursor: pointer; display: flex; align-items: center;
            justify-content: center; transition: all 0.2s; }
        .pagination-controls button:hover { background: #f8fafc; }
        .pagination-controls button.active { background: var(--primary-red); color: white; border-color: var(--primary-red); }

        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px); align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; border-radius: 12px; width: 100%; max-width: 550px; padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); animation: popIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .modal-header h2 { font-size: 18px; font-weight: 700; color: var(--text-dark); }
        .close-modal { font-size: 24px; cursor: pointer; color: var(--text-muted); border: none;
            background: none; transition: all 0.2s; }
        .close-modal:hover { color: var(--primary-red); transform: rotate(90deg); }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: var(--text-dark); }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none; transition: border-color 0.2s; }
        .form-control:focus { border-color: var(--primary-red); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;
            border-top: 1px solid var(--border-color); padding-top: 15px; }
        .btn-cancel { background: #f1f5f9; color: var(--text-dark); border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: 'Inter', sans-serif; }
        .btn-cancel:hover { background: #e2e8f0; }
        .btn-save { background: var(--primary-red); color: white; border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: 'Inter', sans-serif; }
        .btn-save:hover { background: #a31515; transform: translateY(-2px); }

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

    @include('partials.sidebar')

    <main class="main">

        {{-- TOPBAR --}}
        @include('partials.topbar', [
            'searchId' => 'topbar-search',
            'searchPlaceholder' => 'Cari nama, NIM, jurusan, atau mentor...',
            'searchOnkeyup' => 'syncSearch(this.value)'
        ])

        <!-- HEADER PAGE -->
        <div class="page-header animate-fade-in delay-1">
            <div class="page-title">
                <h1>Data Peserta PKL</h1>
                <p>Kelola data peserta (mahasiswa & siswa) yang mengikuti kegiatan PKL di KPU.</p>
            </div>
            <button class="btn-add" onclick="openModalTambah()">
                <i class="fa-solid fa-plus"></i> Tambah Peserta
            </button>
        </div>

        <!-- STATISTIK CARDS -->
        <div class="stats-grid animate-fade-in delay-2">
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-users"></i></div>
                <div class="stat-details">
                    <h3 id="stat-total">0</h3>
                    <p>Total Peserta</p>
                    <span>Peserta terdaftar</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-details">
                    <h3 id="stat-aktif">0</h3>
                    <p>Aktif PKL</p>
                    <span>Sedang melaksanakan PKL</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-school"></i></div>
                <div class="stat-details">
                    <h3 id="stat-siswa">0</h3>
                    <p>Siswa</p>
                    <span>Peserta PKL tingkat sekolah</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="stat-details">
                    <h3 id="stat-mahasiswa">0</h3>
                    <p>Mahasiswa</p>
                    <span>Peserta PKL tingkat kampus</span>
                </div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar animate-fade-in delay-3">
            <div class="filter-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="search-input" placeholder="Cari nama, NIM, atau jurusan..." onkeyup="syncSearch(this.value)" autocomplete="off">
            </div>
            <select class="filter-select" id="filter-jenis" onchange="renderTable()">
                <option value="">Semua Jenis</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="siswa">Siswa</option>
            </select>
            <button class="btn-filter">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </div>

        <!-- TABLE -->
        <div class="table-container animate-fade-in delay-4">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Jenis</th>
                            <th>NIM / NIS</th>
                            <th>Jurusan</th>
                            <th>Asal Instansi</th>
                            <th>Mentor</th>
                            <th>Status PKL</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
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

<!-- MODAL FORM -->
<div class="modal" id="modalForm">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Tambah Peserta</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form id="formMahasiswa" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="input-nama" class="form-control" required placeholder="Contoh: Izma Milien">
                </div>
                <div class="form-group">
                    <label>Jenis Peserta</label>
                    <select name="jenis_peserta" id="input-jenis" class="form-control" required>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NIM / NIS (untuk login)</label>
                    <input type="text" name="nim" id="input-nim" class="form-control" required placeholder="Contoh: 19242269">
                </div>
                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" id="input-jurusan" class="form-control" required placeholder="Contoh: Sistem Informasi">
                </div>
            </div>

            <div class="form-group">
                <label>Asal Instansi (Universitas / Sekolah)</label>
                <input type="text" name="universitas" id="input-universitas" class="form-control" required placeholder="Contoh: Universitas Bina Sarana Informatika">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telepon" id="input-telepon" class="form-control" placeholder="Contoh: 08123456789">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" id="input-alamat" class="form-control" placeholder="Contoh: Tasikmalaya">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="input-tglMulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="input-tglSelesai" class="form-control" required>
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
<div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500; animation: popIn 0.4s ease-out;">
    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
    {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        const notif = document.getElementById('notif-success');
        if (notif) {
            notif.style.transition = 'all 0.3s';
            notif.style.opacity = '0';
            notif.style.transform = 'translateX(50px)';
            setTimeout(() => notif.style.display = 'none', 300);
        }
    }, 4000);
</script>
@endif

<script>
    const dataMahasiswa = @json($peserta ?? []);

    function formatTanggal(dateString) {
        if (!dateString) return "-";
        const date = new Date(dateString);
        const options = { day: '2-digit', month: 'short', year: 'numeric' };
        return date.toLocaleDateString('id-ID', options);
    }

    function getBadgeClass(status) {
        if (status === 'Aktif') return 'status-aktif';
        if (status === 'Menunggu') return 'status-menunggu';
        if (status === 'Selesai') return 'status-selesai';
        return 'status-aktif';
    }

    function getBadgeJenis(jenis) {
        if (jenis === 'siswa') {
            return '<span class="badge-jenis-peserta jenis-siswa">Siswa</span>';
        }
        return '<span class="badge-jenis-peserta jenis-mahasiswa">Mahasiswa</span>';
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function syncSearch(val) {
        const topbar = document.getElementById('topbar-search');
        const filter = document.getElementById('search-input');
        if (topbar && topbar.value !== val) topbar.value = val;
        if (filter && filter.value !== val) filter.value = val;
        renderTable();
    }

    function animateNumber(el, target, duration = 800) {
        if (!el) return;
        const start = parseInt(el.innerText) || 0;
        if (start === target) { el.innerText = target; return; }
        const startTime = performance.now();
        function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.innerText = Math.round(start + (target - start) * eased);
            if (progress < 1) requestAnimationFrame(step);
            else el.innerText = target;
        }
        requestAnimationFrame(step);
    }

    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const topbarVal = (document.getElementById('topbar-search')?.value || '').trim();
        const filterVal = (document.getElementById('search-input')?.value || '').trim();
        const searchVal = (topbarVal || filterVal).toLowerCase();
        const jenisVal = document.getElementById('filter-jenis')?.value || '';
        let html = '';
        let nomor = 1;
        let countFilter = 0;
        let countMahasiswa = 0;
        let countSiswa = 0;
        let countAktif = 0;

        if (dataMahasiswa) {
            dataMahasiswa.forEach(m => {
                if (m.jenis_peserta === 'siswa') countSiswa++;
                else countMahasiswa++;
                if (m.penyelesaian_pkl == null) countAktif++;
            });
        }

        if (!dataMahasiswa || dataMahasiswa.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="11" style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fa-solid fa-database" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Belum ada data peserta di database.
            </td></tr>`;
            ['stat-total', 'stat-aktif', 'stat-siswa', 'stat-mahasiswa'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerText = 0;
            });
            return;
        }

        dataMahasiswa.forEach((mhs, index) => {
            const nama = mhs.user?.name || '-';
            const username = mhs.user?.username || '-';
            const jurusan = mhs.jurusan || '-';
            const universitas = mhs.asal_instansi || '-';
            const mentorNama = mhs.penempatan?.mentor?.user?.name || '-';

            if (jenisVal && mhs.jenis_peserta !== jenisVal) return;

            if (searchVal) {
                const matchNama = nama.toLowerCase().includes(searchVal);
                const matchNim = username.toLowerCase().includes(searchVal);
                const matchJurusan = jurusan.toLowerCase().includes(searchVal);
                const matchUniv = universitas.toLowerCase().includes(searchVal);
                const matchMentor = mentorNama.toLowerCase().includes(searchVal);
                if (!matchNama && !matchNim && !matchJurusan && !matchUniv && !matchMentor) {
                    return;
                }
            }

            countFilter++;

            const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(nama)}&background=random&color=fff&size=100`;
            const isSelesai = mhs.penyelesaian_pkl != null;
            const status = isSelesai ? 'Selesai' : 'Aktif';
            const badgeClass = getBadgeClass(status);

            html += `
                <tr>
                    <td>${nomor++}</td>
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">
                                <img src="${avatarUrl}" alt="${escapeHtml(nama)}">
                            </div>
                            <div>
                                <div class="student-name">${escapeHtml(nama)}</div>
                                <div class="student-mentor">ID: ${mhs.id}</div>
                            </div>
                        </div>
                    </td>
                    <td>${getBadgeJenis(mhs.jenis_peserta)}</td>
                    <td>${escapeHtml(username)}</td>
                    <td>${escapeHtml(jurusan)}</td>
                    <td>${escapeHtml(universitas)}</td>
                    <td>${escapeHtml(mentorNama)}</td>
                    <td><span class="badge-status ${badgeClass}">${status} PKL</span></td>
                    <td>${formatTanggal(mhs.tanggal_mulai)}</td>
                    <td>${formatTanggal(mhs.tanggal_selesai)}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-edit" onclick="openModalEdit(${index})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="btn-delete" onclick="deletePeserta(${index})" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        if (html === '') {
            tableBody.innerHTML = `<tr><td colspan="11" style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fa-solid fa-magnifying-glass" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Tidak ada data yang cocok dengan pencarian <strong>"${escapeHtml(searchVal)}"</strong>
            </td></tr>`;
        } else {
            tableBody.innerHTML = html;
        }

        animateNumber(document.getElementById('stat-total'), dataMahasiswa.length);
        animateNumber(document.getElementById('stat-aktif'), countAktif);
        animateNumber(document.getElementById('stat-siswa'), countSiswa);
        animateNumber(document.getElementById('stat-mahasiswa'), countMahasiswa);

        document.getElementById('pagination-info').innerText =
            `Menampilkan ${countFilter} dari ${dataMahasiswa.length} data`;
    }

    function openModalTambah() {
        document.getElementById('modalTitle').innerText = 'Tambah Peserta';
        document.getElementById('formMahasiswa').reset();
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('formMahasiswa').action = '{{ url("/data-mahasiswa") }}';
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('input-tglMulai').value = today;
        document.getElementById('modalForm').classList.add('active');
    }

    function openModalEdit(index) {
        const mhs = dataMahasiswa[index];
        document.getElementById('modalTitle').innerText = 'Edit Data Peserta';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('formMahasiswa').action = `{{ url('/data-mahasiswa') }}/${mhs.id}`;
        document.getElementById('input-nama').value = mhs.user?.name || '';
        document.getElementById('input-jenis').value = mhs.jenis_peserta || 'mahasiswa';
        document.getElementById('input-nim').value = mhs.user?.username || '';
        document.getElementById('input-jurusan').value = mhs.jurusan || '';
        document.getElementById('input-universitas').value = mhs.asal_instansi || '';
        document.getElementById('input-telepon').value = mhs.no_telepon || '';
        document.getElementById('input-alamat').value = mhs.alamat || '';
        document.getElementById('input-tglMulai').value = mhs.tanggal_mulai || '';
        document.getElementById('input-tglSelesai').value = mhs.tanggal_selesai || '';
        document.getElementById('modalForm').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modalForm').classList.remove('active');
    }

    function deletePeserta(index) {
        const mhs = dataMahasiswa[index];
        const nama = mhs.user?.name || 'peserta ini';
        if (confirm(`Yakin ingin menghapus data ${nama}?\n\nData akan dihapus permanen dari database.`)) {
            const form = document.getElementById('formDelete');
            form.action = `{{ url('/data-mahasiswa') }}/${mhs.id}`;
            form.submit();
        }
    }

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