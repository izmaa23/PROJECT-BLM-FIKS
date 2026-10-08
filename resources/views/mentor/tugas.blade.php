<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tugas - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --green-bg: #d1fae5; --green-text: #059669; --blue-bg: #dbeafe; --blue-text: #2563eb;
            --yellow-bg: #fef3c7; --yellow-text: #d97706; --red-bg: #fee2e2; --red-text: #dc2626; --gray-bg: #f1f5f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; opacity: 0; }
        .dashboard { display: flex; min-height: 100vh; }
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: 250px; background: var(--primary-red); color: white;
            padding: 25px 20px; z-index: 1000; display: flex; flex-direction: column; overflow-y: auto; transition: all 0.3s; }
        .brand { margin-bottom: 35px; padding-left: 10px; }
        .brand h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .brand p { font-size: 10px; opacity: 0.8; }
        .menu { list-style: none; flex-grow: 1; }
        .menu li { margin-bottom: 6px; }
        .menu a { display: flex; align-items: center; height: 42px; padding: 0 15px; color: rgba(255,255,255,0.8);
            text-decoration: none; font-size: 13.5px; font-weight: 500; border-radius: 8px; transition: all 0.2s; }
        .menu a::before { content: ""; width: 6px; height: 6px; background: rgba(255,255,255,0.5); border-radius: 50%; margin-right: 12px; flex-shrink: 0; }
        .menu a:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu a.active { background: rgba(255,255,255,0.15); color: white; font-weight: 600; }
        .menu a.active::before { width: 6px; height: 18px; border-radius: 4px; background: white; }
        .admin-profile { margin-top: auto; padding: 15px; display: flex; align-items: center; gap: 12px;
            background: rgba(255,255,255,0.1); border-radius: 10px; cursor: pointer; }
        .admin-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .admin-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .admin-profile strong { display: block; font-size: 12px; color: white; margin-bottom: 3px; }
        .admin-profile span { font-size: 10px; color: rgba(255,255,255,0.7); }
        .main { margin-left: 250px; flex: 1; padding: 25px 30px; width: calc(100% - 250px); }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .profile { display: flex; align-items: center; gap: 12px; }
        .profile-info { text-align: right; }
        .profile-info strong { display: block; font-size: 13px; }
        .profile-info span { font-size: 10px; color: var(--text-muted); }
        .profile-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; }
        .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .btn-add { background: var(--primary-red); color: white; border: none; padding: 11px 18px; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; font-family: 'Inter', sans-serif; }
        .btn-add:hover { background: #a31515; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .stat-details h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .table-container { background: white; border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 900px; }
        th { background: #f8fafc; color: var(--text-muted); text-align: left; padding: 16px 20px; font-weight: 600; border-bottom: 1px solid var(--border-color); white-space: nowrap; }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        tr:hover { background: #f8fafc; }
        .student-info { display: flex; align-items: center; gap: 12px; }
        .student-avatar { width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-name { font-weight: 600; color: var(--text-dark); margin-bottom: 2px; }
        .student-nim { font-size: 10.5px; color: var(--text-muted); }
        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 600; display: inline-block; min-width: 80px; text-align: center; text-transform: capitalize; }
        .status-belum { background: var(--gray-bg); color: var(--text-muted); }
        .status-sedang { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-selesai { background: var(--green-bg); color: var(--green-text); }
        .status-terlambat { background: var(--red-bg); color: var(--red-text); }
        .action-buttons { display: flex; gap: 8px; }
        .action-buttons button { background: none; border: none; cursor: pointer; font-size: 14px; padding: 5px; border-radius: 4px; }
        .btn-edit { color: #3b82f6; }
        .btn-edit:hover { background: #eff6ff; }
        .btn-delete { color: #ef4444; }
        .btn-delete:hover { background: #fef2f2; }
        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px); align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; border-radius: 12px; width: 100%; max-width: 550px; padding: 25px; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .modal-header h2 { font-size: 18px; font-weight: 700; }
        .close-modal { font-size: 24px; cursor: pointer; color: var(--text-muted); border: none; background: none; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none; background: white; }
        .form-control:focus { border-color: var(--primary-red); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;
            border-top: 1px solid var(--border-color); padding-top: 15px; }
        .btn-cancel { background: #f1f5f9; color: var(--text-dark); border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-save { background: var(--primary-red); color: white; border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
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
        @media (max-width: 768px) { .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="dashboard">
    @include('partials.sidebar')
    <main class="main">
        <div class="topbar animate-fade-in">
            <div></div>
            <div class="profile">
                <div class="profile-info">
                    <strong>{{ session('user_name') }}</strong>
                    <span>{{ ucfirst(session('user_role')) }}</span>
                </div>
                <div class="profile-avatar">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name')) }}&background=random" alt="User">
                </div>
            </div>
        </div>

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Kelola Tugas</h1>
                <p>Berikan tugas ke mahasiswa bimbingan Anda dan pantau progressnya.</p>
            </div>
            <button class="btn-add" onclick="openModalTambah()">
                <i class="fa-solid fa-plus"></i> Beri Tugas Baru
            </button>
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

        <div class="table-container animate-fade-in">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Judul Tugas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tugases as $i => $t)
                            @php
                                $nama = $t->peserta->user->name ?? '-';
                                $nim = $t->peserta->user->username ?? '-';
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=random&color=fff&size=100';
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar"><img src="{{ $avatarUrl }}" alt="{{ $nama }}"></div>
                                        <div>
                                            <div class="student-name">{{ $nama }}</div>
                                            <div class="student-nim">{{ $nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><strong>{{ $t->judul }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d M Y') }}</td>
                                <td><span class="badge-status status-{{ $t->status }}">{{ $t->status }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" onclick="openModalValidasi({{ $t->id }}, '{{ addslashes($t->judul) }}', '{{ $t->status }}', '{{ addslashes($t->catatan_mentor ?? '') }}')" title="Update/Validasi">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <button class="btn-delete" onclick="deleteTugas({{ $t->id }})" title="Hapus">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state">
                                <i class="fa-solid fa-clipboard-list"></i>
                                <p>Belum ada tugas yang diberikan. Klik "Beri Tugas Baru" untuk mulai.</p>
                            </div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH TUGAS -->
<div class="modal" id="modalTambah">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Beri Tugas Baru</h2>
            <button class="close-modal" onclick="closeModalTambah()">&times;</button>
        </div>
        <form action="{{ url('/mentor/tugas') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Mahasiswa <span style="color: red;">*</span></label>
                <select name="peserta_id" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($pesertaBimbingan as $p)
                        <option value="{{ $p->peserta->id }}">{{ $p->peserta->user->name ?? '-' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Judul Tugas <span style="color: red;">*</span></label>
                <input type="text" name="judul" class="form-control" required placeholder="Contoh: Bikin rekap data pemilih">
            </div>
            <div class="form-group">
                <label>Deskripsi <span style="color: red;">*</span></label>
                <textarea name="deskripsi" class="form-control" required placeholder="Jelaskan detail tugas: apa yang harus dikerjakan, target output, dsb..."></textarea>
            </div>
            <div class="form-group">
                <label>Deadline <span style="color: red;">*</span></label>
                <input type="date" name="deadline" class="form-control" required min="{{ \Carbon\Carbon::today()->toDateString() }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModalTambah()">Batal</button>
                <button type="submit" class="btn-save">Beri Tugas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL VALIDASI -->
<div class="modal" id="modalValidasi">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Tugas</h2>
            <button class="close-modal" onclick="closeModalValidasi()">&times;</button>
        </div>
        <form id="formValidasi" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Judul Tugas</label>
                <input type="text" id="validasi-judul" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label>Status <span style="color: red;">*</span></label>
                <select name="status" id="validasi-status" class="form-control" required>
                    <option value="belum">Belum Dikerjakan</option>
                    <option value="sedang">Sedang Dikerjakan</option>
                    <option value="selesai">Selesai</option>
                    <option value="terlambat">Terlambat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Catatan untuk Mahasiswa</label>
                <textarea name="catatan_mentor" id="validasi-catatan" class="form-control" placeholder="Contoh: Kerja bagus, lanjutkan..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModalValidasi()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

<form id="formDelete" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@if(session('success'))
<div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> {{ session('success') }}
</div>
<script>setTimeout(() => { const n = document.getElementById('notif-success'); if(n) n.style.display='none'; }, 4000);</script>
@endif
@if(session('error'))
<div style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fef2f2; color: #dc2626; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> {{ session('error') }}
</div>
@endif

<script>
    function openModalTambah() { document.getElementById('modalTambah').classList.add('active'); }
    function closeModalTambah() { document.getElementById('modalTambah').classList.remove('active'); }

    function openModalValidasi(id, judul, status, catatan) {
        document.getElementById('formValidasi').action = `{{ url('/mentor/tugas') }}/${id}/validasi`;
        document.getElementById('validasi-judul').value = judul;
        document.getElementById('validasi-status').value = status;
        document.getElementById('validasi-catatan').value = catatan;
        document.getElementById('modalValidasi').classList.add('active');
    }
    function closeModalValidasi() { document.getElementById('modalValidasi').classList.remove('active'); }

    function deleteTugas(id) {
        if (confirm('Yakin ingin menghapus tugas ini?')) {
            const form = document.getElementById('formDelete');
            form.action = `{{ url('/mentor/tugas') }}/${id}`;
            form.submit();
        }
    }

    window.onclick = function(e) {
        if (e.target == document.getElementById('modalTambah')) closeModalTambah();
        if (e.target == document.getElementById('modalValidasi')) closeModalValidasi();
    }
</script>
</body>
</html>