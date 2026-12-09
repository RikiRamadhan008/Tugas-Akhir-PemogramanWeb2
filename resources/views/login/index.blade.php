<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — MyLaundry Web</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('ikon/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/mylaundry.css') }}">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card {{ session('login_gagal') ? 'animasi-shake' : '' }}">
            <div class="login-brand">
                <img src="{{ asset('ikon/logo.svg') }}" alt="Logo MyLaundry" class="login-logo">
                <h1>MyLaundry</h1>
                <p>Titip Cucian, Bawa Pulang Senyuman</p>
            </div>

            <div class="login-divider"></div>

            @if (session('sukses'))
                <div class="alert alert-sukses">
                    <div>{{ session('sukses') }}</div>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <div>{{ session('error') }}</div>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-error">
                    <div style="display:flex; align-items:center; gap:8px;">@include('komponen.ikon', ['nama' => 'peringatan', 'ukuran' => 16]) {{ $errors->first('login') }}</div>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control"
                           placeholder="Masukkan username..."
                           value="{{ old('username') }}"
                           autocomplete="username"
                           required
                           autofocus>
                    @error('username')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password..."
                           autocomplete="current-password"
                           required>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="checkbox-row" for="chkShowPassword">
                    <input type="checkbox" id="chkShowPassword">
                    <span>Tampilkan Password</span>
                </label>

                <button type="submit" class="btn btn-primer btn-lg btn-block">Masuk</button>
            </form>
        </div>
    </div>

    <div class="login-footer">
        &copy; 2026 MyLaundry Web by Riki Ramadhan v1.0
    </div>

    <script src="{{ asset('js/mylaundry.js') }}"></script>
</body>
</html>
