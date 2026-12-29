<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Baru - DINE Scope</title>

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
            text-align: center;
            margin-bottom: 20px;
        }

        .description {
            max-width: 407px;
            text-align: center;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form {
            width: 100%;
            max-width: 407px;
        }

        .form-group {
            margin-bottom: 25px;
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
            background: #ffffff;
            color: #302219;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #c99a00;
        }

        .error {
            color: #ff9999;
            font-size: 11px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .buttons a,
        .buttons button {
            flex: 1;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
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
                font-size: 45px;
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

        <h1 class="title">Password Baru</h1>

        <p class="description">
            Silakan buat password baru untuk akun DINE Scope kamu.
            Gunakan minimal 8 karakter agar akun tetap terlindungi.
        </p>

        <form class="form"
              action="{{ route('password.store') }}"
              method="POST">

            @csrf

            <div class="form-group">
                <label for="password">Password Baru</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password baru"
                    required
                >

                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password baru"
                    required
                >
            </div>

            <div class="buttons">

                <a href="{{ route('login') }}" class="back">
                    Kembali
                </a>

                <button type="submit" class="submit">
                    Simpan Password
                </button>

            </div>

        </form>

    </main>

</body>
</html>
