<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMPN 02 Batealit</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-card">
    <img src="{{ asset('images/logo.png') }}" class="login-logo" alt="Logo SMPN 02 Batealit">

    <h2>Login Admin</h2>
    <p>Aplikasi Pendataan SMP Negeri 02 Batealit</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email..." value="{{ old('email', old('login')) }}" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password..." required>

        <div class="form-options">
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember Me</label>
            </div>
            <a href="{{ route('forgot-password') }}" class="forgot-link">Lupa kata sandi?</a>
        </div>

        <button type="submit">Log In ⦿</button>
    </form>
</div>

</body>
</html>