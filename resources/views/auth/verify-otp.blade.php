<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - DINE Scope</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-color: #2b1d15;
            font-family: Arial, sans-serif;
            color: #ffffff;
        }

        .logo {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 150px;
        }

        .wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 150px 20px 30px;
        }

        .title {
            font-family: Georgia, serif;
            font-size: 65px;
            font-weight: normal;
            color: #b88608;
            margin-bottom: 20px;
            text-align: center;
        }

        .description {
            max-width: 407px;
            text-align: center;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form {
            width: 100%;
            max-width: 407px;
        }

        .demo-code {
            background: rgba(184, 134, 8, 0.12);
            border: 1px solid #a77d00;
            border-radius: 7px;
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        .demo-code p {
            color: #c99a00;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .demo-code strong {
            font-size: 28px;
            letter-spacing: 8px;
            color: #ffffff;
        }

        label {
            display: block;
            color: #c99a00;
            font-size: 12px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            text-align: center;
            letter-spacing: 8px;
            font-size: 18px;
        }

        .error {
            color: #ff9999;
            font-size: 12px;
            margin-top: 7px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .buttons a,
        .buttons button {
            flex: 1;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: transparent;
            border: 1px solid #a77d00;
            color: #c99a00;
        }

        .submit {
            background: #b88608;
            border: 1px solid #b88608;
            color: #ffffff;
            font-weight: bold;
        }

        .submit:hover {
            background: #d2a000;
        }

        @media (max-width: 600px) {
            .logo {
                width: 110px;
            }

            .title {
                font-size: 48px;
            }
        }
    </style>
</head>

<body>

    <img
        src="{{ asset('images/dine-scope.png') }}"
        alt="DINE Scope Logo"
        class="logo"
    >

    <main class="wrapper">

        <h1 class="title">Verifikasi OTP</h1>

        <p class="description">
            Masukkan kode verifikasi 6 digit untuk melanjutkan
            proses pengaturan ulang password akun DINE Scope.
            Kode berlaku selama 5 menit.
        </p>

        <form class="form"
              action="{{ route('password.verify.process') }}"
              method="POST">

            @csrf

            <div class="demo-code">
                <p>KODE OTP</p>
                <strong>{{ session('password_reset_demo_otp') }}</strong>
            </div>

            <label for="otp">Masukkan Kode OTP</label>

            <input
                type="text"
                id="otp"
                name="otp"
                placeholder="000000"
                maxlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                required
            >

            @error('otp')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class="buttons">

                <a href="{{ route('password.request') }}" class="back">
                    Kembali
                </a>

                <button type="submit" class="submit">
                    Verifikasi
                </button>

            </div>

        </form>

    </main>

</body>
</html>
