<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyelesaian PKL - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --green-bg: #d1fae5; --green-text: #059669; --yellow-bg: #fef3c7; --yellow-text: #d97706; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; opacity: 0; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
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
            background: rgba(255,255,255,0.1); border-radius: 10px; cursor: pointer; text-decoration: none; color: inherit; }
        .admin-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .admin-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .admin-profile strong { display: block; font-size: 12px; color: white; margin-bottom: 3px; }
        .admin-profile span { font-size: 10px; color: rgba(255,255,255,0.7); }
        .main { margin-left: 250px; flex: 1; padding: 25px 30px; width: calc(100% - 250px); }

        /* TOPBAR */
        .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; gap: 20px; }
        .search-wrapper { position: relative; flex: 1; max-width: 500px; }
        .search-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 14px; pointer-events: none; }
        .search-wrapper input { width: 100%; padding: 11px 15px 11px 40px; border: 1px solid var(--border-color);
            border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s; background: white; }
        .search-wrapper input:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201,28,28,0.08); }
        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right .profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .topbar-right .profile-info { text-align: right; }
        .topbar-right .profile-info strong { display: block; font-size: 13px; color: var(--text-dark); }
        .topbar-right .profile-info span { font-size: 10px; color: var(--text-muted); }
        .topbar-right .profile-avatar { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; background: #e2e8f0; }
        .topbar-right .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .page-header { margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .stat-details h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .table-container { background: white; border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1000px; }
        th { background: #f8fafc; color: var(--text-muted); text-align: left; padding: 16px 20px; font-weight: 600; border-bottom: 1px solid var(--border-color); white-space: nowrap; }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        tr:hover { background: #f8fafc; }
        .student-info { display: flex; align-items: center; gap: 12px; }
        .student-avatar { width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-name { font-weight: 600; color: var(--text-dark); margin-bottom: 2px; }
        .student-nim { font-size: 10.5px; color: var(--text-muted); }
        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 600; display: inline-block; min-width: 100px; text-align: center; }
        .status-belum { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-selesai { background: var(--green-bg); color: var(--green-text); }
        .nilai-akhir { font-size: 14px; font-weight: 700; color: var(--primary-red); }
        .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
        .action-buttons button, .action-buttons a {
            border: none; padding: 7px 12px; border-radius: 6px; font-size: 11px; font-weight: 600;
            cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
            font-family: 'Inter', sans-serif;
        }
        .btn-selesaikan { background: var(--primary-red); color: white; }
        .btn-selesaikan:hover { background: #a31515; }
        .btn-edit-p { background: #3b82f6; color: white; }
        .btn-edit-p:hover { background: #2563eb; }
        .btn-surat { background: #10b981; color: white; }
        .btn-surat:hover { background: #059669; }
        .btn-hapus { background: #ef4444; color: white; }
        .btn-hapus:hover { background: #dc2626; }
        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }

        .search-info {
            background: #dbeafe; color: #2563eb;
            padding: 12px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 500;
            margin-bottom: 15px; display: none;
            align-items: center; gap: 10px;
        }
        .search-info.active { display: flex; }
        .search-info strong { color: #1e40af; }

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
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-save { background: var(--primary-red); color: white; border: none; padding: 10px 18px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .nilai-info { background: #f8fafc; padding: 12px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 12.5px; }
        .nilai-info strong { color: var(--primary-red); }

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
            .topbar { flex-direction: column; align-items: stretch; }
            .search-wrapper { max-width: 100%; width: 100%; }
            .topbar-right { justify-content: space-between; }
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
            'searchPlaceholder' => 'Cari nama mahasiswa, divisi, atau mentor...',
            'searchOnkeyup' => 'filterTable()'
        ])

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Penyelesaian PKL</h1>
                <p>Tandai peserta yang sudah selesai PKL & generate surat keterangan.</p>
            </div>
        </div>

        @php
            $totalPeserta = $pesertas->count();
            $totalSelesai = $pesertas->filter(fn($p) => $p->penyelesaianPkl)->count();
            $belumSelesai = $totalPeserta - $totalSelesai;
        @endphp

        <div class="stats-grid animate-fade-in delay-1">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-users"></i></div>
                <div class="stat-details"><h3>{{ $totalPeserta }}</h3><p>Total Peserta</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="stat-details"><h3>{{ $totalSelesai }}</h3><p>Selesai PKL</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-details"><h3>{{ $belumSelesai }}</h3><p>Masih Berjalan</p></div>
            </div>
        </div>

        <div class="search-info" id="searchInfo">
            <i class="fa-solid fa-filter"></i>
            <span>Menampilkan <strong id="countShown">0</strong> dari <strong id="countTotal">{{ $totalPeserta }}</strong> data (pencarian: "<span id="searchKeyword"></span>")</span>
        </div>

        <div class="table-container animate-fade-in delay-2">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Divisi</th>
                            <th>Mentor</th>
                            <th>Nilai Akhir</th>
                            <th>Status</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        @forelse($pesertas as $i => $p)
                            @php
                                $nama = $p->user->name ?? '-';
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=random&color=fff&size=100';
                                $nilai = $p->penilaian->nilai_akhir ?? null;
                                $sudahSelesai = $p->penyelesaianPkl !== null;
                                $divisiNama = $p->penempatan->divisi->nama_divisi ?? '-';
                                $mentorNama = $p->penempatan->mentor->user->name ?? '-';
                            @endphp
                            <tr data-nama="{{ strtolower($nama) }}"
                                data-divisi="{{ strtolower($divisiNama) }}"
                                data-mentor="{{ strtolower($mentorNama) }}"
                                data-nim="{{ strtolower($p->user->username ?? '') }}">
                                <td class="row-number">{{ $i + 1 }}</td>
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar"><img src="{{ $avatarUrl }}" alt="{{ $nama }}"></div>
                                        <div>
                                            <div class="student-name">{{ $nama }}</div>
                                            <div class="student-nim">{{ $p->user->username ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $divisiNama }}</td>
                                <td>{{ $mentorNama }}</td>
                                <td>
                                    @if($nilai)
                                        <span class="nilai-akhir">{{ number_format($nilai, 1) }}</span>
                                    @else
                                        <span style="color: #94a3b8; font-size: 11px;">Belum dinilai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sudahSelesai)
                                        <span class="badge-status status-selesai">Selesai PKL</span>
                                    @else
                                        <span class="badge-status status-belum">Berjalan</span>
                                    @endif
                                </td>
                                <td>{{ $sudahSelesai ? \Carbon\Carbon::parse($p->penyelesaianPkl->tanggal_selesai)->format('d M Y') : '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        @if($sudahSelesai)
                                            <a href="{{ url('/data-penyelesaian') }}/{{ $p->id }}/surat" target="_blank" class="btn-surat">
                                                <i class="fa-solid fa-print"></i> Surat
                                            </a>
                                            <button class="btn-edit-p" onclick="openModal({{ $p->id }}, '{{ addslashes($nama) }}', '{{ $p->penyelesaianPkl->tanggal_selesai }}', '{{ addslashes($p->penyelesaianPkl->catatan ?? '') }}', '{{ addslashes($p->penyelesaianPkl->nomor_surat ?? '') }}')">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button class="btn-hapus" onclick="hapusPenyelesaian({{ $p->penyelesaianPkl->id }})">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        @else
                                            <button class="btn-selesaikan" onclick="openModal({{ $p->id }}, '{{ addslashes($nama) }}', '', '', '')">
                                                <i class="fa-solid fa-check"></i> Selesaikan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="empty-state">
                                <i class="fa-solid fa-user-graduate"></i>
                                <p>Belum ada peserta yang ditempatkan</p>
                            </div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL -->
<div class="modal" id="modalPenyelesaian">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modal-title">Tandai Selesai PKL</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form action="{{ url('/data-penyelesaian') }}" method="POST">
            @csrf
            <input type="hidden" name="peserta_id" id="input-peserta">

            <div class="nilai-info">
                <strong>Mahasiswa:</strong> <span id="info-nama"></span>
            </div>

            <div class="form-group">
                <label>Tanggal Selesai PKL <span style="color: red;">*</span></label>
                <input type="date" name="tanggal_selesai" id="input-tanggal" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Nomor Surat (opsional)</label>
                <input type="text" name="nomor_surat" id="input-nomor" class="form-control" placeholder="Contoh: 001/PKL/KPU-TSM/X/2026">
            </div>

            <div class="form-group">
                <label>Catatan (opsional)</label>
                <textarea name="catatan" id="input-catatan" class="form-control" placeholder="Contoh: Kerja bagus, selesai tepat waktu."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

<form id="formHapus" method="POST" style="display: none;">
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
    function openModal(pesertaId, nama, tanggal, catatan, nomor) {
        document.getElementById('input-peserta').value = pesertaId;
        document.getElementById('info-nama').textContent = nama;
        document.getElementById('input-tanggal').value = tanggal || new Date().toISOString().split('T')[0];
        document.getElementById('input-catatan').value = catatan;
        document.getElementById('input-nomor').value = nomor;

        document.getElementById('modal-title').textContent = tanggal ? 'Edit Penyelesaian PKL' : 'Tandai Selesai PKL';
        document.getElementById('modalPenyelesaian').classList.add('active');
    }
    function closeModal() { document.getElementById('modalPenyelesaian').classList.remove('active'); }

    function hapusPenyelesaian(id) {
        if (confirm('Yakin ingin menghapus data penyelesaian ini? Surat akan ikut hilang.')) {
            const form = document.getElementById('formHapus');
            form.action = `{{ url('/data-penyelesaian') }}/${id}`;
            form.submit();
        }
    }

    // ==========================================
    // FILTER TABLE (Search dari Topbar)
    // ==========================================
    function filterTable() {
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#table-body tr[data-nama]');
        const infoBox = document.getElementById('searchInfo');
        const countShown = document.getElementById('countShown');
        const countTotal = document.getElementById('countTotal');
        const searchKeyword = document.getElementById('searchKeyword');

        let visible = 0;
        let nomor = 1;

        rows.forEach(row => {
            const nama = row.dataset.nama || '';
            const divisi = row.dataset.divisi || '';
            const mentor = row.dataset.mentor || '';
            const nim = row.dataset.nim || '';

            const match = !searchVal ||
                nama.includes(searchVal) ||
                divisi.includes(searchVal) ||
                mentor.includes(searchVal) ||
                nim.includes(searchVal);

            if (match) {
                row.style.display = '';
                visible++;
                // Reset nomor urut
                const rowNum = row.querySelector('.row-number');
                if (rowNum) rowNum.textContent = nomor++;
            } else {
                row.style.display = 'none';
            }
        });

        // Info box
        if (searchVal) {
            infoBox.classList.add('active');
            countShown.textContent = visible;
            countTotal.textContent = rows.length;
            searchKeyword.textContent = searchVal;
        } else {
            infoBox.classList.remove('active');
        }
    }

    window.onclick = function(e) { if (e.target == document.getElementById('modalPenyelesaian')) closeModal(); }
</script>
</body>
</html>