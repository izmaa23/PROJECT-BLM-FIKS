<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jurnal - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --green-bg: #d1fae5; --green-text: #059669; --blue-bg: #dbeafe; --blue-text: #2563eb;
            --yellow-bg: #fef3c7; --yellow-text: #d97706; --red-bg: #fee2e2; --red-text: #dc2626; }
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

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .btn-export { background: #10b981; color: white; border: none; padding: 11px 18px; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; font-family: 'Inter', sans-serif; }
        .btn-export:hover { background: #059669; }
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
        .filter-bar { background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 18px 20px; margin-bottom: 20px; display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end; }
        .filter-group { flex: 1; min-width: 170px; }
        .filter-group label { display: block; font-size: 11px; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 6px; }
        .filter-control { width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 13px; font-family: 'Inter', sans-serif; outline: none; background: white; cursor: pointer; }
        .filter-control:focus { border-color: var(--primary-red); }
        .btn-reset { background: #f1f5f9; color: var(--text-dark); border: 1px solid var(--border-color);
            padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; height: 40px; }
        .btn-reset:hover { background: #e2e8f0; }
        .filter-info { background: var(--blue-bg); color: var(--blue-text); padding: 12px 18px;
            border-radius: 8px; font-size: 13px; font-weight: 500; margin-bottom: 15px;
            display: flex; align-items: center; gap: 10px; }
        .filter-info strong { color: #1e40af; }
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
        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 600; display: inline-block; min-width: 80px; text-align: center; }
        .status-menunggu { background: var(--yellow-bg); color: var(--yellow-text); }
        .status-disetujui { background: var(--green-bg); color: var(--green-text); }
        .status-ditolak { background: var(--red-bg); color: var(--red-text); }
        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }
        .empty-state p { font-size: 13.5px; }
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
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-group { min-width: 100%; }
            .btn-reset { width: 100%; justify-content: center; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .btn-export { width: 100%; justify-content: center; }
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
            'searchPlaceholder' => 'Cari nama peserta atau kegiatan...',
            'searchOnkeyup' => 'renderTable()'
        ])

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Data Jurnal</h1>
                <p>Rekap jurnal kegiatan seluruh peserta PKL.</p>
            </div>
            <button class="btn-export" onclick="exportCSV()">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </button>
        </div>

        <div class="stats-grid animate-fade-in">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-book"></i></div>
                <div class="stat-details">
                    <h3>{{ $kegiatans->count() }}</h3>
                    <p>Total Jurnal</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-clock"></i></div>
                <div class="stat-details">
                    <h3>{{ $kegiatans->where('status_verifikasi', 'menunggu')->count() }}</h3>
                    <p>Menunggu</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-check"></i></div>
                <div class="stat-details">
                    <h3>{{ $kegiatans->where('status_verifikasi', 'disetujui')->count() }}</h3>
                    <p>Disetujui</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-xmark"></i></div>
                <div class="stat-details">
                    <h3>{{ $kegiatans->where('status_verifikasi', 'ditolak')->count() }}</h3>
                    <p>Ditolak</p>
                </div>
            </div>
        </div>

        <div class="filter-bar animate-fade-in">
            <div class="filter-group">
                <label>Mahasiswa</label>
                <select id="filter-mahasiswa" class="filter-control" onchange="renderTable()">
                    <option value="">Semua Mahasiswa</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Bulan</label>
                <select id="filter-bulan" class="filter-control" onchange="renderTable()">
                    <option value="">Semua Bulan</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select id="filter-status" class="filter-control" onchange="renderTable()">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <button class="btn-reset" onclick="resetFilter()">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>
        </div>

        <div class="filter-info animate-fade-in" id="filter-info" style="display: none;">
            <i class="fa-solid fa-filter"></i>
            <span>Menampilkan <strong id="count-shown">0</strong> dari <strong id="count-total">0</strong> data</span>
        </div>

        <div class="table-container animate-fade-in">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Hasil</th>
                            <th>Status</th>
                            <th>Catatan Mentor</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    const dataKegiatan = @json($kegiatans ?? []);
    const namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function formatBulan(yyyymm) {
        if (!yyyymm) return '';
        const [year, month] = yyyymm.split('-');
        return namaBulan[parseInt(month) - 1] + ' ' + year;
    }
    function formatTanggal(tgl) {
        if (!tgl) return '-';
        const d = new Date(tgl);
        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }
    function getBadgeClass(status) {
        if (status === 'menunggu') return 'status-menunggu';
        if (status === 'disetujui') return 'status-disetujui';
        if (status === 'ditolak') return 'status-ditolak';
        return '';
    }
    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function populateFilters() {
        const mahasiswaSet = new Set();
        const bulanSet = new Set();
        dataKegiatan.forEach(k => {
            const nama = k.peserta?.user?.name;
            if (nama) mahasiswaSet.add(nama);
            if (k.tanggal) bulanSet.add(k.tanggal.substring(0, 7));
        });

        const selMhs = document.getElementById('filter-mahasiswa');
        Array.from(mahasiswaSet).sort().forEach(nama => {
            const o = document.createElement('option');
            o.value = nama; o.textContent = nama; selMhs.appendChild(o);
        });

        const selBulan = document.getElementById('filter-bulan');
        Array.from(bulanSet).sort().reverse().forEach(b => {
            const o = document.createElement('option');
            o.value = b; o.textContent = formatBulan(b); selBulan.appendChild(o);
        });
    }

    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const fMhs = document.getElementById('filter-mahasiswa').value;
        const fBulan = document.getElementById('filter-bulan').value;
        const fStatus = document.getElementById('filter-status').value;

        // Search dari topbar
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();

        const filtered = dataKegiatan.filter(k => {
            if (fMhs && k.peserta?.user?.name !== fMhs) return false;
            if (fBulan && !k.tanggal.startsWith(fBulan)) return false;
            if (fStatus && k.status_verifikasi !== fStatus) return false;

            if (searchVal) {
                const nama = (k.peserta?.user?.name || '').toLowerCase();
                const nim = (k.peserta?.user?.username || '').toLowerCase();
                const keg = (k.kegiatan || '').toLowerCase();
                const hasil = (k.hasil || '').toLowerCase();
                const catatan = (k.catatan_mentor || '').toLowerCase();
                if (!nama.includes(searchVal) && !nim.includes(searchVal) &&
                    !keg.includes(searchVal) && !hasil.includes(searchVal) &&
                    !catatan.includes(searchVal)) {
                    return false;
                }
            }
            return true;
        });

        const infoBox = document.getElementById('filter-info');
        const adaFilter = fMhs || fBulan || fStatus || searchVal;
        if (adaFilter) {
            infoBox.style.display = 'flex';
            document.getElementById('count-shown').textContent = filtered.length;
            document.getElementById('count-total').textContent = dataKegiatan.length;
        } else {
            infoBox.style.display = 'none';
        }

        if (filtered.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="7"><div class="empty-state">
                <i class="fa-solid fa-book"></i>
                <p>${adaFilter ? 'Tidak ada data yang cocok dengan filter' : 'Belum ada data jurnal'}</p>
            </div></td></tr>`;
            return;
        }

        let html = '';
        let nomor = 1;
        filtered.forEach((k) => {
            const nama = k.peserta?.user?.name || '-';
            const nim = k.peserta?.user?.username || '-';
            const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(nama)}&background=random&color=fff&size=100`;
            html += `
                <tr>
                    <td>${nomor++}</td>
                    <td>
                        <div class="student-info">
                            <div class="student-avatar"><img src="${avatarUrl}" alt="${escapeHtml(nama)}"></div>
                            <div>
                                <div class="student-name">${escapeHtml(nama)}</div>
                                <div class="student-nim">${escapeHtml(nim)}</div>
                            </div>
                        </div>
                    </td>
                    <td>${formatTanggal(k.tanggal)}</td>
                    <td style="max-width: 250px;">${escapeHtml(k.kegiatan)}</td>
                    <td style="max-width: 180px;">${escapeHtml(k.hasil) || '-'}</td>
                    <td><span class="badge-status ${getBadgeClass(k.status_verifikasi)}">${k.status_verifikasi.charAt(0).toUpperCase() + k.status_verifikasi.slice(1)}</span></td>
                    <td>${escapeHtml(k.catatan_mentor) || '-'}</td>
                </tr>
            `;
        });
        tableBody.innerHTML = html;
    }

    function resetFilter() {
        document.getElementById('filter-mahasiswa').value = '';
        document.getElementById('filter-bulan').value = '';
        document.getElementById('filter-status').value = '';
        const topbarSearch = document.getElementById('topbar-search');
        if (topbarSearch) topbarSearch.value = '';
        renderTable();
    }

    function exportCSV() {
        const fMhs = document.getElementById('filter-mahasiswa').value;
        const fBulan = document.getElementById('filter-bulan').value;
        const fStatus = document.getElementById('filter-status').value;
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();

        const filtered = dataKegiatan.filter(k => {
            if (fMhs && k.peserta?.user?.name !== fMhs) return false;
            if (fBulan && !k.tanggal.startsWith(fBulan)) return false;
            if (fStatus && k.status_verifikasi !== fStatus) return false;

            if (searchVal) {
                const nama = (k.peserta?.user?.name || '').toLowerCase();
                const nim = (k.peserta?.user?.username || '').toLowerCase();
                const keg = (k.kegiatan || '').toLowerCase();
                const hasil = (k.hasil || '').toLowerCase();
                const catatan = (k.catatan_mentor || '').toLowerCase();
                if (!nama.includes(searchVal) && !nim.includes(searchVal) &&
                    !keg.includes(searchVal) && !hasil.includes(searchVal) &&
                    !catatan.includes(searchVal)) {
                    return false;
                }
            }
            return true;
        });

        if (filtered.length === 0) { alert('Tidak ada data untuk di-export'); return; }

        let csv = 'No,Nama,NIM,Tanggal,Kegiatan,Hasil,Status,Catatan Mentor\n';
        filtered.forEach((k, i) => {
            const nama = k.peserta?.user?.name || '-';
            const nim = k.peserta?.user?.username || '-';
            const keg = (k.kegiatan || '-').replace(/"/g, '""').replace(/\n/g, ' ');
            const hsl = (k.hasil || '-').replace(/"/g, '""').replace(/\n/g, ' ');
            const stat = k.status_verifikasi.charAt(0).toUpperCase() + k.status_verifikasi.slice(1);
            const cat = (k.catatan_mentor || '-').replace(/"/g, '""').replace(/\n/g, ' ');
            csv += `${i + 1},"${nama}","${nim}","${k.tanggal}","${keg}","${hsl}","${stat}","${cat}"\n`;
        });

        const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `jurnal_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    document.addEventListener('DOMContentLoaded', () => {
        populateFilters();
        renderTable();
    });
</script>
</body>
</html>