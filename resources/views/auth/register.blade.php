<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | KPRI RSSA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <header>
        <div class="logo">
            <img src="{{ asset('images/logo-kpri.png') }}"
                 alt="Logo KPRI RSSA"
                 onerror="this.style.display='none'">
        </div>

        <div class="header-login">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </header>

    <main class="card">
        <h1>Daftar Akun</h1>
        <p class="subtitle">
            Lengkapi data berikut untuk membuat akun<br>
            Sistem Informasi Keanggotaan KPRI
        </p>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nik">NIK</label>
                <input id="nik" name="nik" type="text"
                    inputmode="numeric" maxlength="16" minlength="16"
                    pattern="[0-9]{16}"
                    placeholder="Masukkan NIK (16 Digit)"
                    value="{{ old('nik') }}" required>
            </div>

            <div class="field">
                <label for="no_hp">No. HP</label>
                <input id="no_hp" name="no_hp" type="tel"
                    placeholder="Masukkan no HP aktif"
                    value="{{ old('no_hp') }}" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input class="password-input" id="password"
                        name="password" type="password"
                        placeholder="Buat password"
                        autocomplete="new-password" required>
                    <button class="toggle" type="button"
                        onclick="togglePassword('password', this)">Lihat</button>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input-wrap">
                    <input class="password-input" id="password_confirmation"
                        name="password_confirmation" type="password"
                        placeholder="Ulangi password"
                        autocomplete="new-password" required>
                    <button class="toggle" type="button"
                        onclick="togglePassword('password_confirmation', this)">Lihat</button>
                </div>
            </div>

            <label class="terms">
                <input type="checkbox" name="terms" value="1" required>
                <span>
                    Saya menyetujui
                    <a href="#" onclick="alert('Syarat dan Ketentuan akan ditambahkan.'); return false;">Syarat dan Ketentuan</a>
                     yang berlaku.
                </span>
            </label>

            <button class="btn" type="submit">Daftar</button>
        </form>
    </main>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Sembunyi' : 'Lihat';
        }
    </script>
</body>
</html>