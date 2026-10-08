<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Selesai - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --yellow-bg: #fef3c7; --yellow-text: #d97706; --blue-bg: #dbeafe; --blue-text: #2563eb; }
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
        .page-header { margin-bottom: 25px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }
        .card-info { background: white; border: 1px solid var(--border-color); border-radius: 12px; padding: 50px 30px; text-align: center; max-width: 600px; margin: 0 auto; }
        .card-info .icon-big { font-size: 70px; color: var(--yellow-text); margin-bottom: 20px; }
        .card-info h2 { font-size: 22px; font-weight: 700; margin-bottom: 12px; color: var(--text-dark); }
        .card-info p { font-size: 14px; color: var(--text-muted); line-height: 1.7; margin-bottom: 25px; }
        .periode-box { background: #f8fafc; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: left; }
        .periode-box .row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; }
        .periode-box .row .label { color: var(--text-muted); }
        .periode-box .row .value { font-weight: 600; color: var(--text-dark); }
        .badge-status-besar { display: inline-block; padding: 10px 24px; border-radius: 20px; font-size: 13px; font-weight: 700; }
        .status-berjalan { background: var(--yellow-bg); color: var(--yellow-text); }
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
                <h1>Surat Selesai PKL</h1>
                <p>Status & surat keterangan selesai PKL Anda.</p>
            </div>
        </div>

        <div class="card-info animate-fade-in">
            <div class="icon-big"><i class="fa-solid fa-hourglass-half"></i></div>
            <h2>PKL Belum Selesai</h2>
            <p>Surat keterangan selesai belum tersedia. Silakan selesaikan PKL Anda terlebih dahulu dan tunggu verifikasi dari admin.</p>

            <div class="periode-box">
                <div class="row">
                    <span class="label">Nama</span>
                    <span class="value">{{ $peserta->user->name ?? '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">NIM / NIS</span>
                    <span class="value">{{ $peserta->user->username ?? '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">Periode PKL</span>
                    <span class="value">
                        {{ $peserta->tanggal_mulai ? \Carbon\Carbon::parse($peserta->tanggal_mulai)->format('d M Y') : '-' }} 
                        — 
                        {{ $peserta->tanggal_selesai ? \Carbon\Carbon::parse($peserta->tanggal_selesai)->format('d M Y') : '-' }}
                    </span>
                </div>
                <div class="row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="badge-status-besar status-berjalan">Sedang Berjalan</span>
                    </span>
                </div>
            </div>

            <p style="font-size: 12.5px; margin-bottom: 0;">
                <i class="fa-solid fa-info-circle"></i> 
                Kalau PKL Anda sudah selesai tapi surat belum muncul, hubungi admin KPU.
            </p>
        </div>
    </main>
</div>
</body>
</html>