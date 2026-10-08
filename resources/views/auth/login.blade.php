<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIPAK KPU</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* BAGIAN KIRI */
        .left-side {
            width: 50%;
            position: relative;
            overflow: hidden;
            background: #b91c1c;
        }

        .left-side img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(185, 28, 28, 0.78);
        }

        .left-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: white;
        }

        .left-content h1 {
            font-size: 48px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .left-content p {
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
            max-width: 500px;
        }

        .left-content .description {
            font-size: 16px;
            font-weight: 400;
            line-height: 1.6;
            max-width: 450px;
            margin-top: 18px;
        }

        /* BAGIAN KANAN */
        .right-side {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px;
            background: white;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
        }

        .logo {
            width: auto;
            height: 75px;
            margin-bottom: 25px;
        }

        .login-box h2 {
            font-size: 38px;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 35px;
        }

        /* ALERT ERROR */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .remember input {
            accent-color: #dc2626;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #b91c1c;
        }

        .admin-text {
            margin-top: 25px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .admin-text span {
            color: #dc2626;
            font-weight: 600;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
            }

            .left-side {
                width: 100%;
                min-height: 300px;
            }

            .right-side {
                width: 100%;
                padding: 40px 25px;
            }

            .left-content {
                padding: 40px;
            }

            .left-content h1 {
                font-size: 38px;
            }

            .left-content p {
                font-size: 20px;
            }
        }

        @media (max-width: 500px) {
            .left-side {
                min-height: 250px;
            }

            .left-content {
                padding: 30px;
            }

            .left-content h1 {
                font-size: 32px;
            }

            .left-content p {
                font-size: 18px;
            }

            .right-side {
                padding: 35px 20px;
            }

            .login-box h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="left-side">

        <img src="{{ asset('images/gedung-kpu.png') }}" alt="Gedung KPU">

        <div class="overlay"></div>

        <div class="left-content">

            <h1>SIPAK KPU</h1>

            <p>
                Sistem Informasi Pengelolaan PKL KPU
            </p>

            <p class="description">
                Pengelolaan kegiatan Praktik Kerja Lapangan di KPU Kota Tasikmalaya.
            </p>

        </div>

    </div>


    <!-- BAGIAN KANAN -->
    <div class="right-side">

        <div class="login-box">

            <img
                src="{{ asset('images/logo-kpu.png') }}"
                alt="Logo KPU"
                class="logo"
            >

            <h2>Selamat Datang</h2>

            <p class="subtitle">
                Silakan login untuk mengakses sistem
                SIPAK KPU Kota Tasikmalaya
            </p>

            {{-- Notifikasi error kalau login gagal --}}
            @if(session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form action="{{ url('/login') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>


                <div class="remember">

                    <input
                        type="checkbox"
                        id="remember"
                    >

                    <label for="remember">
                        Ingat saya
                    </label>

                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Masuk →
                </button>

            </form>


            <p class="admin-text">
                <span>Hubungi Admin</span>
                jika mengalami kendala
            </p>

        </div>

    </div>

</div>

</body>
</html>