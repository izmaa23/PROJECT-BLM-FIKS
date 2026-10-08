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
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); }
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
        .page-header { margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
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
        .nilai-akhir { font-size: 16px; font-weight: 700; color: var(--primary-red); }
        .predikat { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; background: #d1fae5; color: #059669; }
        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 42px; opacity: 0.3; display: block; margin-bottom: 15px; }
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
                <h1>Data Penilaian</h1>
                <p>Rekap penilaian seluruh peserta PKL.</p>
            </div>
        </div>

        <div class="table-container animate-fade-in">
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
                    <tbody>
                        @forelse($penilaians as $i => $p)
                            @php
                                $nama = $p->peserta->user->name ?? '-';
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=random&color=fff&size=100';
                                $na = $p->nilai_akhir;
                                if ($na >= 85) $pred = 'A';
                                elseif ($na >= 75) $pred = 'B';
                                elseif ($na >= 65) $pred = 'C';
                                elseif ($na >= 55) $pred = 'D';
                                else $pred = 'E';
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar"><img src="{{ $avatarUrl }}" alt="{{ $nama }}"></div>
                                        <div>
                                            <div class="student-name">{{ $nama }}</div>
                                            <div class="student-nim">{{ $p->peserta->user->username ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $p->mentor->user->name ?? '-' }}</td>
                                <td>{{ number_format($p->kedisiplinan, 1) }}</td>
                                <td>{{ number_format($p->tanggung_jawab, 1) }}</td>
                                <td>{{ number_format($p->kerjasama, 1) }}</td>
                                <td>{{ number_format($p->hasil_kerja, 1) }}</td>
                                <td><span class="nilai-akhir">{{ number_format($na, 1) }}</span></td>
                                <td><span class="predikat">{{ $pred }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_penilaian)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10"><div class="empty-state">
                                <i class="fa-solid fa-star"></i>
                                <p>Belum ada data penilaian</p>
                            </div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>