<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SIPAK KPU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <style>
        :root { --primary-red: #c91c1c; --bg-light: #f8fafc; --text-dark: #1e293b; --text-muted: #64748b; --border-color: #e2e8f0;
            --green-bg: #d1fae5; --green-text: #059669; --blue-bg: #dbeafe; --blue-text: #2563eb;
            --yellow-bg: #fef3c7; --yellow-text: #d97706; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes popIn { 0% { opacity: 0; transform: scale(0.95); } 100% { opacity: 1; transform: scale(1); } }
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

        .page-header { margin-bottom: 20px; }
        .page-title h1 { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
        .page-title p { font-size: 13px; color: var(--text-muted); }

        .profile-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 20px;
            margin-bottom: 20px;
            align-items: start;
        }

        .card { background: white; border: 1px solid var(--border-color); border-radius: 12px; padding: 22px; }
        .card-title { font-size: 15px; font-weight: 600; margin-bottom: 6px; color: var(--text-dark);
            display: flex; align-items: center; gap: 8px; }
        .card-title i { color: var(--primary-red); font-size: 14px; }
        .card-subtitle { font-size: 11.5px; color: var(--text-muted); margin-bottom: 18px; }

        .avatar-card { text-align: center; }
        .avatar-big {
            width: 110px; height: 110px; border-radius: 50%;
            overflow: hidden; background: #e2e8f0;
            border: 4px solid #ffffff;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            margin: 0 auto 14px;
        }
        .avatar-big img { width: 100%; height: 100%; object-fit: cover; }

        .avatar-name { font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .avatar-role { font-size: 11px; color: var(--text-muted); margin-bottom: 14px; text-transform: uppercase;
            letter-spacing: 0.5px; font-weight: 600; }

        .btn-photo {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 6px;
            background: #f1f5f9; color: var(--text-dark);
            font-size: 12px; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
            border: 1px solid var(--border-color);
            margin-bottom: 6px;
        }
        .btn-photo:hover { background: var(--primary-red); color: white; border-color: var(--primary-red); }
        .photo-hint { font-size: 10.5px; color: #94a3b8; }

        .avatar-info { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--border-color); text-align: left; }
        .avatar-info-item { display: flex; gap: 10px; padding: 9px 0; font-size: 12px; border-bottom: 1px solid #f1f5f9; }
        .avatar-info-item:last-child { border-bottom: none; }
        .avatar-info-item i { color: var(--primary-red); font-size: 13px; width: 16px; text-align: center; flex-shrink: 0; margin-top: 2px; }
        .avatar-info-item .label { font-size: 10px; color: var(--text-muted); text-transform: uppercase;
            letter-spacing: 0.3px; font-weight: 600; display: block; margin-bottom: 2px; }
        .avatar-info-item .value { color: var(--text-dark); font-weight: 500; line-height: 1.3; word-break: break-word; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 11.5px; font-weight: 600; margin-bottom: 5px; color: var(--text-dark); }
        .form-control {
            width: 100%; padding: 9px 12px;
            border: 1px solid var(--border-color); border-radius: 6px;
            font-size: 12.5px; font-family: 'Inter', sans-serif;
            outline: none; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus { border-color: var(--primary-red); box-shadow: 0 0 0 3px rgba(201,28,28,0.08); }

        .btn-save {
            background: var(--primary-red); color: white; border: none;
            padding: 10px 20px; border-radius: 6px; font-size: 12.5px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: 7px;
            transition: all 0.2s;
        }
        .btn-save:hover { background: #a31515; transform: translateY(-1px); box-shadow: 0 6px 14px -4px rgba(201,28,28,0.4); }

        .form-divider { margin: 18px 0; border: none; border-top: 1px solid var(--border-color); }

        /* CROP MODAL */
        .crop-modal {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(4px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .crop-modal.active { display: flex; }

        .crop-modal-content {
            background: white;
            border-radius: 14px;
            width: 100%;
            max-width: 520px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: popIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            max-height: 90vh;
            overflow-y: auto;
        }

        .crop-modal-header { text-align: center; margin-bottom: 18px; }
        .crop-modal-header h2 { font-size: 17px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .crop-modal-header p { font-size: 12px; color: var(--text-muted); }

        .crop-area {
            position: relative;
            background: #1e293b;
            border-radius: 10px;
            overflow: hidden;
            height: 380px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .crop-area img {
            max-width: 100%;
            max-height: 100%;
            display: block;
        }

        .crop-modal-footer { display: flex; justify-content: center; gap: 10px; }

        .btn-cancel {
            background: #f1f5f9; color: var(--text-dark); border: none;
            padding: 10px 24px; border-radius: 6px; font-size: 13px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }
        .btn-cancel:hover { background: #e2e8f0; }

        .btn-crop-save {
            background: var(--primary-red); color: white; border: none;
            padding: 10px 24px; border-radius: 6px; font-size: 13px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: 7px;
            transition: all 0.2s;
        }
        .btn-crop-save:hover { background: #a31515; }

        /* Bulat di Cropper */
        .cropper-view-box, .cropper-face { border-radius: 50% !important; }
        .cropper-line { background-color: var(--primary-red); }
        .cropper-point { background-color: var(--primary-red); }

        @media (max-width: 1100px) { .profile-grid { grid-template-columns: 1fr; } }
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
        @media (max-width: 600px) {
            .main { padding: 15px; }
            .form-row { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            .avatar-big { width: 90px; height: 90px; }
            .crop-area { height: 280px; }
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
                    <img src="{{ $userAvatarUrl }}" alt="User">
                </div>
            </div>
        </div>

        <div class="page-header animate-fade-in">
            <div class="page-title">
                <h1>Pengaturan Profil</h1>
                <p>Kelola informasi akun dan keamanan Anda.</p>
            </div>
        </div>

        <div class="profile-grid">

            {{-- KIRI: AVATAR --}}
            <div class="card avatar-card animate-fade-in delay-1">
                <div class="avatar-big">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Avatar" id="avatarPreview">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=200" alt="Avatar" id="avatarPreview">
                    @endif
                </div>

                <div class="avatar-name">{{ $user->name }}</div>
                <div class="avatar-role">
                    <i class="fa-solid fa-circle" style="font-size: 6px; vertical-align: middle; color: {{ $user->role === 'admin' ? '#c91c1c' : ($user->role === 'mentor' ? '#2563eb' : '#059669') }};"></i>
                    {{ ucfirst($user->role) }}
                </div>

                <label for="photoInput" class="btn-photo">
                    <i class="fa-solid fa-camera"></i> Ganti Foto
                </label>
                <input type="file" id="photoInput" name="photo" accept="image/*" style="display: none;"
                    onchange="pilihFoto(this)">
                <div class="photo-hint">JPG/PNG, maks 5MB</div>

                @if($user->role === 'peserta' && $peserta)
                    <div class="avatar-info">
                        <div class="avatar-info-item">
                            <i class="fa-solid fa-id-card"></i>
                            <div><span class="label">NIM / NIS</span><span class="value">{{ $user->username }}</span></div>
                        </div>
                        <div class="avatar-info-item">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <div><span class="label">Jurusan</span><span class="value">{{ $peserta->jurusan ?? '-' }}</span></div>
                        </div>
                        <div class="avatar-info-item">
                            <i class="fa-solid fa-building-columns"></i>
                            <div><span class="label">Asal Instansi</span><span class="value">{{ $peserta->asal_instansi ?? '-' }}</span></div>
                        </div>
                    </div>
                @endif

                @if($user->role === 'mentor' && $mentor)
                    <div class="avatar-info">
                        <div class="avatar-info-item">
                            <i class="fa-solid fa-id-card"></i>
                            <div><span class="label">NIP</span><span class="value">{{ $mentor->nip ?? '-' }}</span></div>
                        </div>
                        <div class="avatar-info-item">
                            <i class="fa-solid fa-briefcase"></i>
                            <div><span class="label">Jabatan</span><span class="value">{{ $mentor->jabatan ?? '-' }}</span></div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- KANAN: FORM --}}
            <div class="card animate-fade-in delay-2">
                <div class="card-title"><i class="fa-solid fa-user"></i> Informasi Profil</div>
                <div class="card-subtitle">Perbarui nama, username, dan data kontak Anda.</div>

                <form action="{{ url('/profile') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>{{ $user->role === 'peserta' ? 'NIM / NIS' : 'Username' }}</label>
                            <input type="text" name="username" class="form-control"
                                value="{{ old('username', $user->username) }}" required>
                        </div>
                    </div>

                    @if($user->role === 'peserta' && $peserta)
                        <div class="form-row">
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control"
                                    value="{{ old('no_telepon', $peserta->no_telepon) }}"
                                    placeholder="Contoh: 081234567890">
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                                <input type="text" name="alamat" class="form-control"
                                    value="{{ old('alamat', $peserta->alamat) }}"
                                    placeholder="Contoh: Tasikmalaya">
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </form>

                <hr class="form-divider">

                <div class="card-title"><i class="fa-solid fa-lock"></i> Ganti Password</div>
                <div class="card-subtitle">Gunakan password yang kuat dan mudah Anda ingat.</div>

                <form action="{{ url('/profile/password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" class="form-control"
                            placeholder="Masukkan password lama Anda" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="password_baru" class="form-control"
                                placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="password_baru_confirmation" class="form-control"
                                placeholder="Ulangi password baru" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-key"></i> Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>

{{-- MODAL CROP FOTO --}}
<div class="crop-modal" id="cropModal">
    <div class="crop-modal-content">
        <div class="crop-modal-header">
            <h2>Atur Foto Profil</h2>
            <p>Geser & zoom untuk mengatur bagian yang ingin ditampilkan</p>
        </div>

        <div class="crop-area">
            <img id="cropImage" src="" alt="Crop">
        </div>

        <div class="crop-modal-footer">
            <button type="button" class="btn-cancel" onclick="closeCropModal()">Batal</button>
            <button type="button" class="btn-crop-save" id="btnSimpanFoto" onclick="simpanFoto()">
                <i class="fa-solid fa-check"></i> Simpan Foto
            </button>
        </div>
    </div>
</div>

{{-- FORM TERSEMBUNYI UNTUK FOTO --}}
<form id="photoForm" action="{{ url('/profile/photo') }}" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="photo_base64" id="photoBase64">
</form>

{{-- NOTIFIKASI --}}
@if(session('success'))
<div id="notif-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #d1fae5; color: #059669; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> {{ session('success') }}
</div>
<script>setTimeout(() => { const n = document.getElementById('notif-success'); if(n) n.style.display='none'; }, 5000);</script>
@endif
@if(session('error'))
<div id="notif-error" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fef2f2; color: #dc2626; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> {{ session('error') }}
</div>
<script>setTimeout(() => { const n = document.getElementById('notif-error'); if(n) n.style.display='none'; }, 5000);</script>
@endif

@if($errors->any())
<div style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fef2f2; color: #dc2626; padding: 15px 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> {{ $errors->first() }}
</div>
@endif

<script>
    let cropper = null;

    function pilihFoto(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar (JPG, PNG, atau WebP).');
            input.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            openCropModal(e.target.result);
        };
        reader.readAsDataURL(file);

        input.value = '';
    }

    function openCropModal(imageSrc) {
        const modal = document.getElementById('cropModal');
        const image = document.getElementById('cropImage');

        image.src = imageSrc;
        modal.classList.add('active');

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        image.onload = function() {
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
                background: false,
            });
        };
    }

    function simpanFoto() {
        if (!cropper) return;

        const btn = document.getElementById('btnSimpanFoto');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingQuality: 'high',
        });

        const base64 = canvas.toDataURL('image/jpeg', 0.9);

        document.getElementById('photoBase64').value = base64;
        document.getElementById('photoForm').submit();
    }

    function closeCropModal() {
        const modal = document.getElementById('cropModal');
        modal.classList.remove('active');

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    document.getElementById('cropModal').addEventListener('click', function(e) {
        if (e.target === this) closeCropModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('cropModal');
            if (modal.classList.contains('active')) closeCropModal();
        }
    });
</script>

</body>
</html>