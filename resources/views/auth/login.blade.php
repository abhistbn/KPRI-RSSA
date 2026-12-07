<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KPRI RSSA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="card">
        <h1>Selamat Datang</h1>
        <p class="subtitle">Silakan login untuk mengakses sistem.</p>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error" style="margin-bottom: 20px">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="field">
                <label for="userid">Username / NIK</label>
                <input id="userid" name="userid" type="text"
                    placeholder="Masukkan Username atau NIK"
                    value="{{ old('userid') }}"
                    autocomplete="username" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input class="password-input" id="password"
                        name="password" type="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password" required>
                    <button class="toggle" type="button"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password">Lihat</button>
                </div>
            </div>

            <a class="forgot" href="#"
                onclick="alert('Silakan hubungi administrator untuk reset password.'); return false;">
                Lupa password?
            </a>

            <button class="btn" type="submit">Login</button>
        </form>

        <div class="separator">atau</div>

        <a class="btn-outline" href="{{ route('register') }}">
            Registrasi
        </a>
    </main>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Sembunyi' : 'Lihat';
            button.setAttribute(
                'aria-label',
                visible ? 'Sembunyikan password' : 'Tampilkan password'
            );
        }
    </script>
</body>
</html>