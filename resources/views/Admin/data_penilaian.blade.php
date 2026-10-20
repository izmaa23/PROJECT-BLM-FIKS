<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penilaian - SIPAK KPU</title>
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
        @keyframes rowFadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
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

        /* STATISTIK */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; border: 1px solid var(--border-color); border-radius: 10px;
            padding: 20px; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center;
            justify-content: center; font-size: 20px; flex-shrink: 0; }
        .icon-red { background: #fef2f2; color: var(--primary-red); }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-details h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
        .stat-details p { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        .table-container { background: white; border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1000px; }
        th { background: #f8fafc; color: var(--text-muted); text-align: left; padding: 16px 20px; font-weight: 600; border-bottom: 1px solid var(--border-color); white-space: nowrap; }
        td { padding: 16px 20px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        tr:hover { background: #f8fafc; }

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

        .student-info { display: flex; align-items: center; gap: 12px; }
        .student-avatar { width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-name { font-weight: 600; color: var(--text-dark); margin-bottom: 2px; }
        .student-nim { font-size: 10.5px; color: var(--text-muted); }
        .nilai-akhir { font-size: 16px; font-weight: 700; color: var(--primary-red); }
        .predikat { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .predikat-a { background: #d1fae5; color: #059669; }
        .predikat-b { background: #dbeafe; color: #2563eb; }
        .predikat-c { background: #fef3c7; color: #d97706; }
        .predikat-d { background: #fed7aa; color: #ea580c; }
        .predikat-e { background: #fee2e2; color: #dc2626; }

        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }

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
            'searchPlaceholder' => 'Cari nama mahasiswa atau mentor...',
            'searchOnkeyup' => 'renderTable()'
        ])

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Data Penilaian</h1>
                <p>Rekap penilaian seluruh peserta PKL.</p>
            </div>
        </div>

        <!-- STATISTIK CARDS -->
        <div class="stats-grid animate-fade-in delay-1">
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-star"></i></div>
                <div class="stat-details">
                    <h3 id="stat-total">0</h3>
                    <p>Total Penilaian</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-award"></i></div>
                <div class="stat-details">
                    <h3 id="stat-a">0</h3>
                    <p>Predikat A</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-medal"></i></div>
                <div class="stat-details">
                    <h3 id="stat-avg">0.0</h3>
                    <p>Rata-rata Nilai</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-trophy"></i></div>
                <div class="stat-details">
                    <h3 id="stat-max">0.0</h3>
                    <p>Nilai Tertinggi</p>
                </div>
            </div>
        </div>

        <div class="table-container animate-fade-in delay-2">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Mentor</th>
                            <th>Kedisiplinan</th>
                            <th>Tanggung Jawab</th>
                            <th>Kerjasama</th>
                            <th>Hasil Kerja</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    const dataPenilaian = @json($penilaians ?? []);

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatTanggal(tgl) {
        if (!tgl) return '-';
        const d = new Date(tgl);
        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function getPredikat(na) {
        if (na >= 85) return { label: 'A', class: 'predikat-a' };
        if (na >= 75) return { label: 'B', class: 'predikat-b' };
        if (na >= 65) return { label: 'C', class: 'predikat-c' };
        if (na >= 55) return { label: 'D', class: 'predikat-d' };
        return { label: 'E', class: 'predikat-e' };
    }

    function animateNumber(el, target, duration = 800, decimal = false) {
        if (!el) return;
        const start = parseFloat(el.innerText) || 0;
        if (start === target) {
            el.innerText = decimal ? target.toFixed(1) : target;
            return;
        }
        const startTime = performance.now();
        function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = start + (target - start) * eased;
            el.innerText = decimal ? current.toFixed(1) : Math.round(current);
            if (progress < 1) requestAnimationFrame(step);
            else el.innerText = decimal ? target.toFixed(1) : target;
        }
        requestAnimationFrame(step);
    }

    function renderTable() {
        const tableBody = document.getElementById('table-body');
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();

        let html = '';
        let nomor = 1;
        let countFilter = 0;
        let countA = 0;
        let totalNilai = 0;
        let maxNilai = 0;

        if (!dataPenilaian || dataPenilaian.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="10"><div class="empty-state">
                <i class="fa-solid fa-star"></i>
                <p>Belum ada data penilaian</p>
            </div></td></tr>`;
            ['stat-total', 'stat-a'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerText = 0;
            });
            document.getElementById('stat-avg').innerText = '0.0';
            document.getElementById('stat-max').innerText = '0.0';
            return;
        }

        dataPenilaian.forEach((p) => {
            const nama = p.peserta?.user?.name || '-';
            const nim = p.peserta?.user?.username || '-';
            const mentorNama = p.mentor?.user?.name || '-';
            const na = parseFloat(p.nilai_akhir) || 0;

            // Filter search
            if (searchVal) {
                const matchNama = nama.toLowerCase().includes(searchVal);
                const matchNim = nim.toLowerCase().includes(searchVal);
                const matchMentor = mentorNama.toLowerCase().includes(searchVal);
                if (!matchNama && !matchNim && !matchMentor) return;
            }

            countFilter++;
            totalNilai += na;
            if (na > maxNilai) maxNilai = na;

            const pred = getPredikat(na);
            if (pred.label === 'A') countA++;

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
                    <td>${escapeHtml(mentorNama)}</td>
                    <td>${parseFloat(p.kedisiplinan || 0).toFixed(1)}</td>
                    <td>${parseFloat(p.tanggung_jawab || 0).toFixed(1)}</td>
                    <td>${parseFloat(p.kerjasama || 0).toFixed(1)}</td>
                    <td>${parseFloat(p.hasil_kerja || 0).toFixed(1)}</td>
                    <td><span class="nilai-akhir">${na.toFixed(1)}</span></td>
                    <td><span class="predikat ${pred.class}">${pred.label}</span></td>
                    <td>${formatTanggal(p.tanggal_penilaian)}</td>
                </tr>
            `;
        });

        if (html === '') {
            tableBody.innerHTML = `<tr><td colspan="10" style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fa-solid fa-magnifying-glass" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Tidak ada data yang cocok dengan pencarian <strong>"${escapeHtml(searchVal)}"</strong>
            </td></tr>`;
        } else {
            tableBody.innerHTML = html;
        }

        // Statistik
        const avg = countFilter > 0 ? totalNilai / countFilter : 0;
        animateNumber(document.getElementById('stat-total'), dataPenilaian.length);
        animateNumber(document.getElementById('stat-a'), countA);
        animateNumber(document.getElementById('stat-avg'), avg, 800, true);
        animateNumber(document.getElementById('stat-max'), maxNilai, 800, true);
    }

    document.addEventListener('DOMContentLoaded', renderTable);
</script>
</body>
</html>