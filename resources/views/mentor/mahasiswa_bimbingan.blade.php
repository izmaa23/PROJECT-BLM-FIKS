<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa Bimbingan - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --green-bg: #d1fae5; --green-text: #059669; --blue-bg: #dbeafe; --blue-text: #2563eb;
            --yellow-bg: #fef3c7; --yellow-text: #d97706; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes rowFadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; opacity: 0; }
        .delay-1 { animation-delay: 0.1s; }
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

        .search-info {
            background: var(--blue-bg); color: var(--blue-text);
            padding: 12px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 500;
            margin-bottom: 15px; display: none;
            align-items: center; gap: 10px;
        }
        .search-info.active { display: flex; }
        .search-info strong { color: #1e40af; }

        .mhs-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .mhs-card {
            background: white; border: 1px solid var(--border-color);
            border-radius: 12px; padding: 22px;
            transition: all 0.2s;
            animation: rowFadeIn 0.4s ease-out forwards;
            opacity: 0;
        }
        .mhs-card:nth-child(1) { animation-delay: 0.05s; }
        .mhs-card:nth-child(2) { animation-delay: 0.10s; }
        .mhs-card:nth-child(3) { animation-delay: 0.15s; }
        .mhs-card:nth-child(4) { animation-delay: 0.20s; }
        .mhs-card:nth-child(n+5) { animation-delay: 0.25s; }
        .mhs-card:hover { box-shadow: 0 10px 25px -15px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .mhs-header { display: flex; align-items: center; gap: 15px; padding-bottom: 18px; border-bottom: 1px solid var(--border-color); margin-bottom: 18px; }
        .mhs-avatar { width: 55px; height: 55px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; }
        .mhs-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .mhs-info { flex: 1; min-width: 0; }
        .mhs-nama { font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 3px; }
        .mhs-nim { font-size: 11.5px; color: var(--text-muted); margin-bottom: 4px; }
        .mhs-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 10px; font-weight: 600; }
        .badge-mahasiswa { background: var(--blue-bg); color: var(--blue-text); }
        .badge-siswa { background: var(--yellow-bg); color: var(--yellow-text); }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 15px; }
        .info-item { background: #f8fafc; padding: 10px 12px; border-radius: 8px; }
        .info-item label { font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px; letter-spacing: 0.3px; }
        .info-item p { font-size: 12.5px; color: var(--text-dark); font-weight: 500; }
        .stat-row { display: flex; gap: 8px; padding-top: 15px; border-top: 1px solid var(--border-color); }
        .stat-mini { flex: 1; text-align: center; padding: 8px 4px; }
        .stat-mini .num { font-size: 18px; font-weight: 700; color: var(--primary-red); }
        .stat-mini .lbl { font-size: 9.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-top: 3px; letter-spacing: 0.3px; }
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); color: var(--text-muted); }
        .empty-state i { font-size: 60px; opacity: 0.3; display: block; margin-bottom: 15px; }
        .empty-state h3 { font-size: 17px; color: var(--text-dark); margin-bottom: 8px; }
        .empty-state p { font-size: 13px; }
        @media (max-width: 1024px) { .mhs-grid { grid-template-columns: 1fr; } }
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
            .info-grid { grid-template-columns: 1fr; }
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
            'searchPlaceholder' => 'Cari nama, NIM, jurusan, atau divisi...',
            'searchOnkeyup' => 'filterMahasiswa()'
        ])

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Mahasiswa Bimbingan Saya</h1>
                <p>Daftar mahasiswa yang berada di bawah bimbingan Anda beserta statistik aktivitasnya.</p>
            </div>
        </div>

        <div class="search-info" id="searchInfo">
            <i class="fa-solid fa-filter"></i>
            <span>Menampilkan <strong id="countShown">0</strong> dari <strong id="countTotal">{{ $penempatans->count() }}</strong> mahasiswa (pencarian: "<span id="searchKeyword"></span>")</span>
        </div>

        @if($penempatans->count() > 0)
            <div class="mhs-grid" id="mhsGrid">
                @foreach($penempatans as $p)
                    @php
                        $mhs = $p->peserta;
                        $nama = $mhs->user->name ?? '-';
                        $nim = $mhs->user->username ?? '-';
                        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=random&color=fff&size=100';
                        $jumlahHadir = $mhs->absensis->where('status', 'hadir')->count();
                        $jumlahJurnal = $mhs->kegiatans->count();
                        $jumlahTugasSelesai = $mhs->tugases->where('status', 'selesai')->count();
                        $jumlahTugasTotal = $mhs->tugases->count();
                        $nilaiAkhir = $mhs->penilaian->nilai_akhir ?? null;
                        $jurusanMhs = $mhs->jurusan ?? '-';
                        $divisiMhs = $p->divisi->nama_divisi ?? '-';
                    @endphp
                    <div class="mhs-card"
                         data-nama="{{ strtolower($nama) }}"
                         data-nim="{{ strtolower($nim) }}"
                         data-jurusan="{{ strtolower($jurusanMhs) }}"
                         data-divisi="{{ strtolower($divisiMhs) }}">
                        <div class="mhs-header">
                            <div class="mhs-avatar"><img src="{{ $avatarUrl }}" alt="{{ $nama }}"></div>
                            <div class="mhs-info">
                                <div class="mhs-nama">{{ $nama }}</div>
                                <div class="mhs-nim">{{ $nim }}</div>
                                <span class="mhs-badge {{ $mhs->jenis_peserta === 'siswa' ? 'badge-siswa' : 'badge-mahasiswa' }}">
                                    {{ ucfirst($mhs->jenis_peserta ?? '-') }}
                                </span>
                            </div>
                        </div>

                        <!-- STATUS PKL -->
                        @if($mhs->penyelesaianPkl)
                            <div style="background: #f0fdf4; border: 1px solid #d1fae5; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <div>
                                    <div style="font-size: 11px; font-weight: 700; color: #059669; text-transform: uppercase;">✅ Selesai PKL</div>
                                    <div style="font-size: 11px; color: #059669; margin-top: 2px;">
                                        {{ \Carbon\Carbon::parse($mhs->penyelesaianPkl->tanggal_selesai)->format('d M Y') }}
                                    </div>
                                </div>
                                <a href="{{ url('/mentor/surat') }}/{{ $mhs->id }}" target="_blank" style="background: #059669; color: white; padding: 7px 14px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                                    <i class="fa-solid fa-file-alt"></i> Lihat Surat
                                </a>
                            </div>
                        @else
                            <div style="background: #fffbeb; border: 1px solid #fef3c7; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <div style="font-size: 11px; font-weight: 700; color: #d97706; text-transform: uppercase;">🟡 Sedang Berjalan</div>
                                <button onclick="openModalSelesai({{ $mhs->id }}, '{{ addslashes($nama) }}')" style="background: #c91c1c; color: white; padding: 7px 14px; border-radius: 6px; border: none; font-size: 11px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; font-family: 'Inter', sans-serif;">
                                    <i class="fa-solid fa-check"></i> Selesaikan PKL
                                </button>
                            </div>
                        @endif

                        <div class="info-grid">
                            <div class="info-item">
                                <label>Jurusan</label>
                                <p>{{ $jurusanMhs }}</p>
                            </div>
                            <div class="info-item">
                                <label>Asal Instansi</label>
                                <p>{{ $mhs->asal_instansi ?? '-' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Divisi</label>
                                <p>{{ $divisiMhs }}</p>
                            </div>
                            <div class="info-item">
                                <label>Subbagian</label>
                                <p>{{ $p->subbagian->nama_subbagian ?? '-' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Tanggal Mulai</label>
                                <p>{{ $p->tanggal_mulai ? \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') : '-' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Tanggal Selesai</label>
                                <p>{{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') : '-' }}</p>
                            </div>
                        </div>

                        <div class="stat-row">
                            <div class="stat-mini">
                                <div class="num">{{ $jumlahHadir }}</div>
                                <div class="lbl">Hadir</div>
                            </div>
                            <div class="stat-mini">
                                <div class="num">{{ $jumlahJurnal }}</div>
                                <div class="lbl">Jurnal</div>
                            </div>
                            <div class="stat-mini">
                                <div class="num">{{ $jumlahTugasSelesai }}/{{ $jumlahTugasTotal }}</div>
                                <div class="lbl">Tugas</div>
                            </div>
                            <div class="stat-mini">
                                <div class="num">{{ $nilaiAkhir ? number_format($nilaiAkhir, 1) : '-' }}</div>
                                <div class="lbl">Nilai</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="empty-state" id="emptySearch" style="display: none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ada mahasiswa yang cocok dengan pencarian <strong id="emptyKeyword"></strong></p>
            </div>
        @else
            <div class="empty-state animate-fade-in">
                <i class="fa-solid fa-user-graduate"></i>
                <h3>Belum Ada Mahasiswa Bimbingan</h3>
                <p>Admin belum menempatkan mahasiswa ke bimbingan Anda.</p>
            </div>
        @endif

        <!-- MODAL SELESAIKAN PKL -->
        <div class="modal" id="modalSelesai" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px); align-items: center; justify-content: center;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 500px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                    <h2 style="font-size: 18px; font-weight: 700;">Tandai Selesai PKL</h2>
                    <button onclick="closeModalSelesai()" style="font-size: 24px; cursor: pointer; color: #64748b; border: none; background: none;">&times;</button>
                </div>
                <form action="{{ url('/mentor/penyelesaian') }}" method="POST">
                    @csrf
                    <input type="hidden" name="peserta_id" id="selesai-peserta-id">

                    <div style="background: #f8fafc; padding: 12px 15px; border-radius: 8px; margin-bottom: 15px;">
                        <div style="font-size: 12.5px;"><strong>Mahasiswa:</strong> <span id="selesai-nama"></span></div>
                        <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
                            <i class="fa-solid fa-info-circle"></i> Nomor surat akan diisi oleh admin KPU.
                        </div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px;">Tanggal Selesai PKL <span style="color: red;">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ \Carbon\Carbon::today()->toDateString() }}" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px;">Catatan (opsional)</label>
                        <textarea name="catatan" placeholder="Contoh: Kerja bagus, selesai tepat waktu." style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none; resize: vertical; min-height: 80px;"></textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                        <button type="button" onclick="closeModalSelesai()" style="background: #f1f5f9; color: #1e293b; border: none; padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;">Batal</button>
                        <button type="submit" style="background: #c91c1c; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;">Tandai Selesai</button>
                    </div>
                </form>
            </div>
        </div>

    </main>
</div>

<script>
    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ==========================================
    // FILTER MAHASISWA (Search dari Topbar)
    // ==========================================
    function filterMahasiswa() {
        const searchVal = (document.getElementById('topbar-search')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('#mhsGrid .mhs-card');
        const infoBox = document.getElementById('searchInfo');
        const emptyState = document.getElementById('emptySearch');
        const countShown = document.getElementById('countShown');
        const countTotal = document.getElementById('countTotal');
        const searchKeyword = document.getElementById('searchKeyword');
        const emptyKeyword = document.getElementById('emptyKeyword');

        if (!cards.length) return;

        let visible = 0;

        cards.forEach(card => {
            const nama = card.dataset.nama || '';
            const nim = card.dataset.nim || '';
            const jurusan = card.dataset.jurusan || '';
            const divisi = card.dataset.divisi || '';

            const match = !searchVal ||
                nama.includes(searchVal) ||
                nim.includes(searchVal) ||
                jurusan.includes(searchVal) ||
                divisi.includes(searchVal);

            if (match) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (searchVal) {
            infoBox.classList.add('active');
            countShown.textContent = visible;
            countTotal.textContent = cards.length;
            searchKeyword.textContent = escapeHtml(searchVal);

            if (visible === 0) {
                emptyState.style.display = 'block';
                emptyKeyword.textContent = '"' + escapeHtml(searchVal) + '"';
            } else {
                emptyState.style.display = 'none';
            }
        } else {
            infoBox.classList.remove('active');
            emptyState.style.display = 'none';
        }
    }

    function openModalSelesai(pesertaId, nama) {
        document.getElementById('selesai-peserta-id').value = pesertaId;
        document.getElementById('selesai-nama').textContent = nama;
        document.getElementById('modalSelesai').style.display = 'flex';
    }
    function closeModalSelesai() {
        document.getElementById('modalSelesai').style.display = 'none';
    }
    window.onclick = function(e) {
        if (e.target == document.getElementById('modalSelesai')) closeModalSelesai();
    }
</script>

</body>
</html>