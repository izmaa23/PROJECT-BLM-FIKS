<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Selesai PKL - SIPAK KPU</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; background: #e2e8f0; padding: 20px; }
        
        .toolbar {
            max-width: 800px; margin: 0 auto 20px;
            background: white; padding: 15px 20px; border-radius: 8px;
            display: flex; justify-content: space-between; align-items: center; gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-family: Arial, sans-serif;
        }
        .toolbar h1 { font-size: 14px; color: #1e293b; }
        .toolbar .btn {
            padding: 10px 20px; border: none; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px;
            font-family: Arial, sans-serif;
        }
        .btn-print { background: #c91c1c; color: white; }
        .btn-print:hover { background: #a31515; }
        .btn-back { background: #f1f5f9; color: #1e293b; text-decoration: none; }
        .btn-back:hover { background: #e2e8f0; }

        .surat {
            max-width: 800px; margin: 0 auto;
            background: white; padding: 60px 70px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.15);
            font-size: 13pt; line-height: 1.6;
            color: #000;
        }

        /* ==================================================
           KOP SURAT (LOGO GANTI PAKAI GAMBAR)
        ================================================== */
        .kop {
            display: flex; align-items: center; gap: 20px;
            border-bottom: 4px double #000;
            padding-bottom: 15px; margin-bottom: 5px;
        }
        .kop-logo {
            width: 90px; height: 90px;
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .kop-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .instansi { font-size: 14pt; font-weight: bold; letter-spacing: 1px; }
        .kop-text .sub { font-size: 12pt; font-weight: bold; }
        .kop-text .alamat { font-size: 10pt; margin-top: 5px; font-style: italic; }

        .kop-line { border-bottom: 1px solid #000; margin-bottom: 30px; }

        .judul-surat {
            text-align: center; margin-bottom: 30px;
        }
        .judul-surat h2 {
            font-size: 15pt; font-weight: bold;
            text-decoration: underline; letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .judul-surat p { font-size: 12pt; }

        .isi { text-align: justify; margin-bottom: 25px; }
        .isi p { margin-bottom: 12px; }

        .data-table {
            margin: 20px 0 20px 30px;
            font-size: 12pt;
            line-height: 2;
        }
        .data-table td:first-child { width: 180px; vertical-align: top; }
        .data-table td:nth-child(2) { width: 15px; vertical-align: top; }

        /* ==================================================
           KOTAK NILAI (DIPERKECIL)
        ================================================== */
        .nilai-box {
            background: #f8fafc;
            border: 1px solid #c91c1c;
            border-radius: 6px;
            padding: 8px 15px;
            margin: 15px 0;
            text-align: center;
        }
        .nilai-box .label {
            font-size: 10pt; font-weight: bold; color: #c91c1c;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .nilai-box .score {
            font-size: 14pt; font-weight: bold; color: #c91c1c;
            margin: 3px 0;
        }
        .nilai-box .predikat {
            font-size: 10pt; color: #1e293b;
        }

        .tanda-tangan {
            margin-top: 50px;
            text-align: right;
            padding-right: 50px;
        }
        .tanda-tangan .kota-tgl { margin-bottom: 5px; font-size: 12pt; }
        .tanda-tangan .jabatan { margin-bottom: 70px; font-size: 12pt; }
        .tanda-tangan .nama {
            font-weight: bold;
            border-top: 1px solid #000;
            display: inline-block;
            padding-top: 5px;
            font-size: 12pt;
        }

        @media print {
            body { background: white; padding: 0; }
            .toolbar { display: none; }
            .surat { box-shadow: none; padding: 30px 40px; max-width: 100%; }
            @page { size: A4; margin: 1.5cm; }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <h1><i>📄</i> Preview Surat Keterangan Selesai PKL</h1>
    <div>
        <a href="{{ $backUrl ?? url('/data-penyelesaian') }}" class="btn btn-back">← {{ $backLabel ?? 'Kembali' }}</a>
        <button class="btn btn-print" onclick="window.print()">🖨️ Print / Save PDF</button>
    </div>
</div>

@php
    $mhs = $peserta;
    $nama = $mhs->user->name ?? '-';
    $nim = $mhs->user->username ?? '-';
    $penempatan = $mhs->penempatan;
    $penilaian = $mhs->penilaian;
    $penyelesaian = $mhs->penyelesaianPkl;
    
    $nilaiAkhir = $penilaian->nilai_akhir ?? null;
    if ($nilaiAkhir) {
        if ($nilaiAkhir >= 85) $predikat = 'A - Sangat Baik';
        elseif ($nilaiAkhir >= 75) $predikat = 'B - Baik';
        elseif ($nilaiAkhir >= 65) $predikat = 'C - Cukup';
        elseif ($nilaiAkhir >= 55) $predikat = 'D - Kurang';
        else $predikat = 'E - Sangat Kurang';
    } else {
        $predikat = '-';
    }
@endphp

<div class="surat">

    <!-- KOP SURAT (DENGAN LOGO KPU) -->
    <div class="kop">
        <div class="kop-logo">
            <img src="{{ asset('images/logo-kpu.png') }}" alt="Logo KPU">
        </div>
        <div class="kop-text">
            <div class="instansi">KOMISI PEMILIHAN UMUM</div>
            <div class="sub">KOTA TASIKMALAYA</div>
            <div class="alamat">Jl. Pemuda No. 1, Tasikmalaya, Jawa Barat | Telp: (0265) 123456</div>
        </div>
    </div>
    <div class="kop-line"></div>

    <!-- JUDUL -->
    <div class="judul-surat">
        <h2>SURAT KETERANGAN SELESAI PRAKTIK KERJA LAPANGAN</h2>
        <p>Nomor: {{ $penyelesaian->nomor_surat ?? '-/PKL/KPU-TSM/' . date('Y') }}</p>
    </div>

    <!-- ISI -->
    <div class="isi">
        <p>Yang bertanda tangan di bawah ini, Kepala Komisi Pemilihan Umum (KPU) Kota Tasikmalaya, dengan ini menerangkan bahwa:</p>

        <table class="data-table">
            <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $nama }}</strong></td></tr>
            <tr><td>NIM / NIS</td><td>:</td><td>{{ $nim }}</td></tr>
            <tr><td>Jenis Peserta</td><td>:</td><td>{{ ucfirst($mhs->jenis_peserta ?? '-') }}</td></tr>
            <tr><td>Jurusan</td><td>:</td><td>{{ $mhs->jurusan ?? '-' }}</td></tr>
            <tr><td>Asal Instansi</td><td>:</td><td>{{ $mhs->asal_instansi ?? '-' }}</td></tr>
            <tr><td>Divisi / Subbagian</td><td>:</td><td>{{ $penempatan->divisi->nama_divisi ?? '-' }} / {{ $penempatan->subbagian->nama_subbagian ?? '-' }}</td></tr>
            <tr><td>Mentor Pembimbing</td><td>:</td><td>{{ $penempatan->mentor->user->name ?? '-' }}</td></tr>
            <tr><td>Periode PKL</td><td>:</td><td>{{ $penempatan->tanggal_mulai ? \Carbon\Carbon::parse($penempatan->tanggal_mulai)->format('d F Y') : '-' }} s.d. {{ $penyelesaian->tanggal_selesai ? \Carbon\Carbon::parse($penyelesaian->tanggal_selesai)->format('d F Y') : '-' }}</td></tr>
        </table>

        <p>Bahwa nama tersebut di atas telah melaksanakan Praktik Kerja Lapangan (PKL) di Komisi Pemilihan Umum Kota Tasikmalaya dan dinyatakan <strong>SELESAI</strong> dengan hasil sebagai berikut:</p>

        <!-- NILAI -->
        @if($nilaiAkhir)
        <div class="nilai-box">
            <div class="label">Nilai Akhir</div>
            <div class="score">{{ number_format($nilaiAkhir, 1) }}</div>
            <div class="predikat">Predikat: {{ $predikat }}</div>
        </div>
        @endif

        @if($penyelesaian->catatan)
        <p><strong>Catatan:</strong> {{ $penyelesaian->catatan }}</p>
        @endif

        <p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="tanda-tangan">
        <div class="kota-tgl">Tasikmalaya, {{ $penyelesaian->tanggal_selesai ? \Carbon\Carbon::parse($penyelesaian->tanggal_selesai)->format('d F Y') : date('d F Y') }}</div>
        <div class="jabatan">Kepala KPU Kota Tasikmalaya</div>
        <div class="nama">( ......................................... )</div>
    </div>

</div>

<script>
    // Auto trigger print? Uncomment kalau mau auto print
    // window.onload = () => setTimeout(() => window.print(), 500);
</script>

</body>
</html>