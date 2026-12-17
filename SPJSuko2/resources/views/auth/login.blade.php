<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SPJ Puskesmas Sukoharjo 2</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f8fc;
        }

        .login-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* BAGIAN KIRI */
        .left-panel {
            width: 62%;
            min-height: 100vh;
            padding: 65px 9%;
            color: white;
            background:
                radial-gradient(circle at 15% 85%,
                rgba(0, 190, 220, 0.4), transparent 35%),
                linear-gradient(135deg, #07558d, #087db5, #079acb);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            right: -130px;
            top: -100px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            left: -100px;
            bottom: -100px;
        }

        .hero-content {
            max-width: 650px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 48px;
            line-height: 1.15;
            font-weight: 800;
            margin: 0 0 20px;
        }

        .hero-title span {
            color: #91d8ff;
        }

        .hero-description {
            max-width: 480px;
            font-size: 16px;
            line-height: 1.8;
            color: #e0f2fe;
            margin-bottom: 38px;
        }

        /* FITUR */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            max-width: 510px;
        }

        .feature-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 15px;
            min-height: 78px;
            border-radius: 13px;
            border: 1px solid rgba(255,255,255,0.17);
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(5px);
        }

        .feature-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: rgba(255,255,255,0.18);
            font-size: 19px;
        }

        .feature-card strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .feature-card small {
            display: block;
            font-size: 11px;
            line-height: 1.5;
            color: #d7edfa;
        }

        .left-footer {
            margin-top: 45px;
            color: rgba(255,255,255,0.65);
            font-size: 11px;
            position: relative;
            z-index: 1;
        }

        /* BAGIAN KANAN */
        .right-panel {
            width: 38%;
            min-height: 100vh;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 55px;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .brand {
            margin-bottom: 30px;
        }

        .brand-logos {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 28px;
        }

        .brand-logos img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand h1 {
            font-size: 29px;
            color: #172536;
            margin: 0 0 7px;
            font-weight: 800;
        }

        .brand p {
            color: #89939e;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }

        /* KETERANGAN AKSES */
        .access-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px;
            background: #eef8fd;
            border: 1px solid #d5edf8;
            border-radius: 11px;
            margin-bottom: 24px;
        }

        .access-icon {
            font-size: 22px;
        }

        .access-info strong {
            display: block;
            color: #1769aa;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .access-info small {
            color: #708394;
            font-size: 11px;
            line-height: 1.5;
        }

        /* FORM */
        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: #263746;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 51px;
            padding: 0 16px;
            border: 1px solid #dce3ea;
            border-radius: 11px;
            background: #fafbfd;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #1598d0;
            background: white;
            box-shadow: 0 0 0 3px rgba(21,152,208,0.10);
        }

        .form-group input::placeholder {
            color: #a4adb8;
        }

        .error-message {
            background: #fff0f0;
            color: #c0392b;
            border: 1px solid #ffd6d6;
            border-radius: 9px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-button {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #087db5, #16b4df);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 7px 18px rgba(8,125,181,0.20);
            transition: 0.2s;
            margin-top: 5px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(8,125,181,0.28);
        }

        .login-footer {
            text-align: center;
            color: #9aa4ad;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .left-panel {
                width: 55%;
                padding: 45px 6%;
            }

            .right-panel {
                width: 45%;
                padding: 35px 25px;
            }

            .hero-title {
                font-size: 37px;
            }
        }

        @media (max-width: 650px) {
            .login-wrapper {
                flex-direction: column;
            }

            .left-panel {
                width: 100%;
                min-height: auto;
                padding: 45px 25px;
            }

            .hero-title {
                font-size: 34px;
            }

            .hero-description {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .feature-grid {
                gap: 9px;
            }

            .feature-card {
                padding: 12px 10px;
            }

            .left-footer {
                margin-top: 25px;
            }

            .right-panel {
                width: 100%;
                min-height: auto;
                padding: 45px 25px;
            }

            .brand h1 {
                font-size: 25px;
            }
        }

        @media (max-width: 360px) {
            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- BAGIAN KIRI -->
    <section class="left-panel">

        <div class="hero-content">

            <h1 class="hero-title">
                SPJ Puskesmas<br>
                <span>Sukoharjo 2</span>
            </h1>

            <p class="hero-description">
                Sistem informasi terpadu untuk pengelolaan
                jadwal pegawai, Surat Perintah Tugas (SPT),
                dan administrasi kegiatan Bantuan Operasional
                Kesehatan (BOK) secara lebih mudah, tertib,
                dan efisien.
            </p>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <div>
                        <strong>Surat Perintah Tugas</strong>
                        <small>Pengelolaan surat tugas pegawai</small>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <div>
                        <strong>Jadwal Pegawai</strong>
                        <small>Pengaturan jadwal tugas bulanan</small>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <div>
                        <strong>Data Pegawai</strong>
                        <small>Pengelolaan data tenaga kesehatan</small>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📄</div>
                    <div>
                        <strong>Dokumen Digital</strong>
                        <small>Pembuatan dokumen surat tugas</small>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <div>
                        <strong>Monitoring Kegiatan</strong>
                        <small>Pemantauan kegiatan dan jadwal</small>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🏫</div>
                    <div>
                        <strong>Data Desa dan Sekolah</strong>
                        <small>Daftar desa dan lembaga pendidikan wilayah kerja</small>
                    </div>
                </div>

            </div>

        </div>

        <div class="left-footer">
            © 2026 SPJ Puskesmas Sukoharjo 2
            · Kabupaten Wonosobo
        </div>

    </section>

    <!-- BAGIAN KANAN -->
    <section class="right-panel">

        <div class="login-box">

            <div class="brand">

                <div class="brand-logos">

                    <img
                        src="{{ asset('images/wonosobo.png') }}"
                        alt="Logo Kabupaten Wonosobo"
                    >

                    <img
                        src="{{ asset('images/pkm.png') }}"
                        alt="Logo Puskesmas"
                    >

                </div>

                <h1>Selamat Datang</h1>

                <p>
                    Silakan masuk untuk mengakses
                    Sistem Informasi SPJ Puskesmas Sukoharjo 2.
                </p>

            </div>

            <!-- KETERANGAN ADMIN DAN PEGAWAI -->
            <div class="access-info">
                <div class="access-icon">🔐</div>
                <div>
                    <strong>Akses Admin & Pegawai</strong>
                    <small>
                        Gunakan akun yang telah diberikan oleh
                        administrator. Sistem akan mengarahkan
                        Anda sesuai hak akses akun.
                    </small>
                </div>
            </div>

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ url('/login') }}">

                @csrf

                <div class="form-group">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username atau NIP Anda"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Kata Sandi</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi Anda"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button type="submit" class="login-button">
                    ➜ Masuk ke Dashboard
                </button>

            </form>

            <div class="login-footer">
                Akun pegawai dan admin dikelola oleh administrator.<br>
                © 2026 SPJ Puskesmas Sukoharjo 2<br>
                Kabupaten Wonosobo
            </div>

        </div>

    </section>

</div>

</body>
</html>