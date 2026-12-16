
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
            background: linear-gradient(135deg, #e5f1ff, #f5f9fd, #dceee9);
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 38px 35px;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(25, 70, 100, 0.13);
            border: 1px solid #edf1f5;
        }

        /* LOGO */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-images {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 25px;
            margin-bottom: 20px;
        }

        .logo-images img {
            width: 82px;
            height: 82px;
            object-fit: contain;
        }

        .logo h1 {
            color: #1769aa;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 8px;
            letter-spacing: 0.5px;
        }

        .logo h3 {
            color: #374151;
            font-size: 15px;
            margin: 0 0 7px;
            font-weight: 700;
        }

        .logo p {
            color: #7b8794;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        .line {
            width: 65px;
            height: 4px;
            border-radius: 10px;
            background: #20a477;
            margin: 17px auto 0;
        }

        /* FORM LOGIN */
        .login-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-title h2 {
            color: #263746;
            font-size: 21px;
            margin: 0 0 6px;
        }

        .login-title p {
            color: #89939e;
            font-size: 13px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce3ea;
            border-radius: 9px;
            font-size: 14px;
            background: #fafcfe;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #1769aa;
            background: white;
            box-shadow: 0 0 0 3px rgba(23, 105, 170, 0.09);
        }

        input::placeholder {
            color: #aab3bc;
        }

        /* TOMBOL */
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #1769aa, #168c78);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(23, 105, 170, 0.2);
        }

        /* PESAN ERROR */
        .error-message {
            background: #fff0f0;
            color: #c0392b;
            border: 1px solid #ffd6d6;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #9aa4ad;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 27px;
            border-top: 1px solid #edf0f3;
            padding-top: 18px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 23px;
            }

            .logo h1 {
                font-size: 21px;
            }

            .logo-images img {
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- IDENTITAS DAN LOGO -->
        <div class="logo">

            <div class="logo-images">

                <img
                    src="{{ asset('images/wonosobo.png') }}"
                    alt="Logo Wonosobo"
                >

                <img
                    src="{{ asset('images/pkm.png') }}"
                    alt="Logo Puskesmas"
                >

            </div>

            <h1>SPJ PUSKESMAS</h1>

            <h3>SUKOHARJO 2</h3>

            <p>
                SISTEM PENGELOLAAN JADWAL<br>
                DAN SURAT TUGAS BOK
            </p>

            <div class="line"></div>

        </div>


        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">
                MASUK KE SISTEM
            </button>

        </form>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 SPJ Puskesmas Sukoharjo 2<br>
            Kabupaten Wonosobo
        </div>

    </div>

</body>
</html>
