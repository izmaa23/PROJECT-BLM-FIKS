<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - SIPAK KPU</title>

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
            --red-bg: #fee2e2;
            --red-text: #dc2626;
            --gray-bg: #f1f5f9;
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
        .page-header { margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card {
            background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px;
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .stat-details h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* TUGAS */
        .tugas-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .tugas-card {
            background: white; border: 1px solid var(--border-color);
            border-radius: 12px; padding: 20px; transition: all 0.2s;
        }
        .tugas-card:hover { box-shadow: 0 10px 25px -15px rgba(0,0,0,0.1); }
        .tugas-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; gap: 10px; }
        .tugas-judul { font-size: 15px; font-weight: 700; color: var(--text-dark); }
        .badge-status {
            padding: 5px 12px; border-radius: 20px; font-size: 10px;
            font-weight: 600; text-transform: capitalize; white-space: nowrap;
        }
        .status-belum { background: var(--gray-bg); color: var(--text-muted); }
        .status-sedang { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-selesai { background: var(--green-bg); color: var(--green-text); }
        .status-terlambat { background: var(--red-bg); color: var(--red-text); }
        .tugas-deskripsi { font-size: 12.5px; color: var(--text-muted); line-height: 1.6; margin-bottom: 15px; }
        .tugas-meta {
            display: flex; gap: 15px; font-size: 11px; color: var(--text-muted);
            margin-bottom: 15px; padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color); flex-wrap: wrap;
        }
        .tugas-meta i { margin-right: 4px; }
        .tugas-actions { display: flex; gap: 10px; }
        .btn-update {
            background: var(--primary-red); color: white; border: none; padding: 8px 16px;
            border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }
        .btn-update:hover { background: #a31515; }
        .btn-update.done { background: #cbd5e1; cursor: not-allowed; }

        .empty-state {
            text-align: center; padding: 60px 20px; background: white;
            border-radius: 12px; border: 1px solid var(--border-color); color: var(--text-muted);
        }
        .empty-state i { font-size: 60px; opacity: 0.3; display: block; margin-bottom: 15px; }

        /* MODAL */
        .modal {
            display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px);
            align-items: center; justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white; border-radius: 12px; width: 100%; max-width: 550px;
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
        .info-box {
            background: var(--blue-bg); color: var(--blue-text); padding: 12px 15px;
            border-radius: 8px; font-size: 12.5px; margin-bottom: 15px; line-height: 1.5;
        }
        .modal-footer {
            display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;
            border-top: 1px solid var(--border-color); padding-top: 15px;
        }
        .btn-cancel {
            background: #f1f5f9; color: var(--text-dark); border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-save {
            background: var(--primary-red); color: white; border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .tugas-grid { grid-template-columns: 1fr; }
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
            'searchPlaceholder' => 'Cari tugas...',
            'searchOnkeyup' => 'filterTugas()'
        ])

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Tugas Saya</h1>
                <p>Daftar tugas yang diberikan mentor Anda. Kerjakan dan update statusnya di sini.</p>
            </div>
        </div>

        <div class="stats-grid animate-fade-in">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-list-check"></i></div>
                <div class="stat-details"><h3>{{ $tugases->count() }}</h3><p>Total Tugas</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-details"><h3>{{ $tugases->whereIn('status', ['belum', 'sedang'])->count() }}</h3><p>Sedang Berjalan</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-check"></i></div>
                <div class="stat-details"><h3>{{ $tugases->where('status', 'selesai')->count() }}</h3><p>Selesai</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-exclamation-triangle"></i></div>
                <div class="stat-details"><h3>{{ $tugases->where('status', 'terlambat')->count() }}</h3><p>Terlambat</p></div>
            </div>
        </div>

        @if($tugases->count() > 0)
            <div class="tugas-grid">
                @foreach($tugases as $t)
                    <div class="tugas-card animate-fade-in">
                        <div class="tugas-header">
                            <div class="tugas-judul">{{ $t->judul }}</div>
                            <span class="badge-status status-{{ $t->status }}">{{ $t->status }}</span>
                        </div>
                        <div class="tugas-deskripsi">{{ $t->deskripsi }}</div>

                        @if($t->hasil_kerja)
                            <div style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                                <div style="font-size: 11px; font-weight: 600; color: var(--text-muted); margin-bottom: 5px;">HASIL ANDA:</div>
                                <div style="font-size: 12.5px; color: var(--text-dark);">{{ $t->hasil_kerja }}</div>
                            </div>
                        @endif

                        @if($t->catatan_mentor)
                            <div class="info-box">
                                <strong><i class="fa-solid fa-comment"></i> Catatan Mentor:</strong><br>
                                {{ $t->catatan_mentor }}
                            </div>
                        @endif

                        <div class="tugas-meta">
                            <span><i class="fa-solid fa-calendar"></i> Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M Y') }}</span>
                            @if($t->tanggal_selesai)
                                <span><i class="fa-solid fa-check"></i> Selesai: {{ \Carbon\Carbon::parse($t->tanggal_selesai)->format('d M Y') }}</span>
                            @endif
                        </div>

                        <div class="tugas-actions">
                            @if($t->status === 'selesai')
                                <button class="btn-update done" disabled>
                                    <i class="fa-solid fa-check"></i> Sudah Selesai
                                </button>
                            @else
                                <button type="button" class="btn-update"
                                    data-id="{{ $t->id }}"
                                    data-status="{{ $t->status }}"
                                    data-hasil="{{ $t->hasil_kerja }}"
                                    onclick="openModalUpdate(this)">
                                    <i class="fa-solid fa-pen"></i> Update Status
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state animate-fade-in">
                <i class="fa-solid fa-clipboard-list"></i>
                <p style="font-size: 15px; font-weight: 500;">Belum ada tugas dari mentor</p>
                <p style="font-size: 13px; margin-top: 8px;">Tunggu instruksi dari mentor Anda</p>
            </div>
        @endif

    </main>
</div>

<!-- MODAL UPDATE -->
<div class="modal" id="modalUpdate">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Tugas</h2>
            <button type="button" class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form id="formUpdate" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Status <span style="color: red;">*</span></label>
                <select name="status" id="update-status" class="form-control" required>
                    <option value="belum">Belum Dikerjakan</option>
                    <option value="sedang">Sedang Dikerjakan</option>
                    <option value="selesai">Selesai (Kumpulkan Hasil)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Hasil Kerja / Progress</label>
                <textarea name="hasil_kerja" id="update-hasil" class="form-control" placeholder="Contoh: Sudah input 50 data dari 200 target. Kendala: data tidak lengkap."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Update</button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> {{ session('success') }}
</div>
<script>setTimeout(() => { const n = document.getElementById('notif-success'); if (n) n.style.display = 'none'; }, 4000);</script>
@endif

<script>
    function openModalUpdate(btn) {
        const { id, status, hasil } = btn.dataset;
        document.getElementById('formUpdate').action = `{{ url('/peserta/tugas') }}/${id}`;
        document.getElementById('update-status').value = status;
        document.getElementById('update-hasil').value = hasil || '';
        document.getElementById('modalUpdate').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modalUpdate').classList.remove('active');
    }

    window.onclick = function (e) {
        if (e.target == document.getElementById('modalUpdate')) closeModal();
    };

    // Pencarian tugas (dipanggil dari topbar)
    function filterTugas() {
        const q = document.getElementById('topbar-search').value.toLowerCase();
        document.querySelectorAll('.tugas-card').forEach(card => {
            card.style.display = card.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    }
</script>

</body>
</html>