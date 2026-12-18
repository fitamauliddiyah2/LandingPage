<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - SMPN 02 Batealit</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
        .login-card {
            width: 400px;
        }
        .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: -12px;
            margin-bottom: 15px;
            display: block;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6f42c1;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <img src="{{ asset('images/logo.png') }}" class="login-logo" alt="Logo SMPN 02 Batealit">

    <h2>Reset Kata Sandi</h2>
    <p>Masukkan email/username Anda untuk mereset password</p>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul style="margin-left: 18px; padding-left: 0;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('forgot-password.post') }}">
        @csrf

        <label for="identifier">Email / Username Akun</label>
        <input type="text" id="identifier" name="identifier" placeholder="Contoh: admin@gmail.com atau Admin" value="{{ old('identifier') }}" required autofocus>
        <span class="form-hint">Masukkan Email atau Username terdaftar saat ini.</span>

        <label for="password">Password Baru</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password baru (min. 6 karakter)..." required>

        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru..." required>

        <button type="submit">Reset Password ⦿</button>

        <a href="{{ route('login') }}" class="back-link">← Kembali ke Halaman Login</a>
    </form>
</div>

</body>
</html>
