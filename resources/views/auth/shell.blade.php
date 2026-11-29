<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>{{ request()->routeIs('register') ? 'Daftar Akun' : 'Masuk' }} - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ms-auth-page">
    @php($isRegisterPage = request()->routeIs('register'))

    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="ms-auth-shell" data-auth-mode="{{ $isRegisterPage ? 'register' : 'login' }}">
            <section class="ms-auth-form" aria-label="Formulir akun">
                <div class="ms-auth-panels">
                    <section
                        class="ms-auth-panel ms-auth-login-panel {{ $isRegisterPage ? '' : 'is-active' }}"
                        data-auth-panel="login"
                        aria-hidden="{{ $isRegisterPage ? 'true' : 'false' }}"
                        @if ($isRegisterPage) inert @endif
                    >
                        <div class="ms-auth-form-inner">
                            <h1 tabindex="-1">Selamat datang kembali</h1>
                            <p class="ms-auth-form-intro">Masuk ke akun MeetSpace Anda untuk melanjutkan.</p>

                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (! $isRegisterPage && $errors->any())
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('login.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="login-email" class="form-label">Alamat Email</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="login-email"
                                        name="email"
                                        value="{{ $isRegisterPage ? '' : old('email') }}"
                                        placeholder="nama@perusahaan.com"
                                        autocomplete="email"
                                        required
                                        @if (! $isRegisterPage) autofocus @endif
                                    >
                                </div>

                                <div class="mb-4">
                                    <label for="login-password" class="form-label">Kata Sandi</label>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="login-password"
                                        name="password"
                                        placeholder="Masukkan kata sandi"
                                        autocomplete="current-password"
                                        required
                                    >
                                </div>

                                <div class="d-flex justify-content-end mb-4">
                                    <a href="{{ route('password.request') }}" class="small fw-semibold text-decoration-none">
                                        Lupa Password?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    Masuk
                                </button>
                            </form>

                            <p class="text-secondary small text-center mt-4 mb-0">
                                Belum memiliki akun?
                                <a href="{{ route('register') }}" data-auth-switch="register" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                            </p>
                            <p class="text-secondary small text-center mt-2 mb-0">
                                Sudah mendaftar?
                                <a href="{{ route('registration-status.show') }}" class="fw-semibold text-decoration-none">Periksa status pendaftaran</a>
                            </p>
                        </div>
                    </section>

                    <section
                        class="ms-auth-panel ms-auth-register-panel {{ $isRegisterPage ? 'is-active' : '' }}"
                        data-auth-panel="register"
                        aria-hidden="{{ $isRegisterPage ? 'false' : 'true' }}"
                        @unless ($isRegisterPage) inert @endunless
                    >
                        <div class="ms-auth-form-inner">
                            <h1 tabindex="-1">Buat akun baru</h1>
                            <p class="ms-auth-form-intro">Daftarkan akun karyawan untuk menggunakan MeetSpace.</p>

                            @if ($isRegisterPage && $errors->any())
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('register.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="register-name" class="form-label">Nama Lengkap</label>
                                    <input
                                        type="text"
                                        class="form-control @if ($isRegisterPage) @error('name') is-invalid @enderror @endif"
                                        id="register-name"
                                        name="name"
                                        value="{{ $isRegisterPage ? old('name') : '' }}"
                                        placeholder="Masukkan nama lengkap"
                                        autocomplete="name"
                                        required
                                    >
                                    @if ($isRegisterPage)
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="register-email" class="form-label">Alamat Email</label>
                                    <input
                                        type="email"
                                        class="form-control @if ($isRegisterPage) @error('email') is-invalid @enderror @endif"
                                        id="register-email"
                                        name="email"
                                        value="{{ $isRegisterPage ? old('email') : '' }}"
                                        placeholder="nama@perusahaan.com"
                                        autocomplete="email"
                                        required
                                    >
                                    @if ($isRegisterPage)
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="register-password" class="form-label">Kata Sandi</label>
                                    <input
                                        type="password"
                                        class="form-control @if ($isRegisterPage) @error('password') is-invalid @enderror @endif"
                                        id="register-password"
                                        name="password"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        required
                                    >
                                    @if ($isRegisterPage)
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <label for="register-password-confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="register-password-confirmation"
                                        name="password_confirmation"
                                        placeholder="Masukkan ulang kata sandi"
                                        autocomplete="new-password"
                                        required
                                    >
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    Daftar Sekarang
                                </button>
                            </form>

                            <p class="text-secondary small text-center mt-4 mb-0">
                                Sudah memiliki akun?
                                <a href="{{ route('login') }}" data-auth-switch="login" class="fw-semibold text-decoration-none">Masuk</a>
                            </p>
                            <p class="text-secondary small text-center mt-2 mb-0">
                                Sudah mendaftar?
                                <a href="{{ route('registration-status.show') }}" class="fw-semibold text-decoration-none">Periksa status pendaftaran</a>
                            </p>
                        </div>
                    </section>
                </div>
            </section>

            <aside class="ms-auth-story ms-auth-visual">
                <video
                    class="ms-auth-visual-media"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    poster="{{ asset('images/meeting-room-poster.jpg') }}"
                    aria-hidden="true"
                    tabindex="-1"
                >
                    <source src="{{ asset('videos/meeting-room.mp4') }}" type="video/mp4">
                </video>
                <div class="ms-auth-visual-overlay" aria-hidden="true"></div>

                <div class="ms-auth-story-content">
                    <a class="ms-auth-logo-link" href="{{ route('home') }}" aria-label="MeetSpace - Kembali ke beranda">
                        <x-meetspace-logo />
                    </a>
                    <h2>Ruang kerja untuk kolaborasi yang lebih baik.</h2>
                    <p>Temukan ruang meeting, atur pemesanan, dan ikuti setiap pembaruan dalam satu ruang kerja.</p>
                </div>
                <span class="ms-auth-story-footer">Ruang meeting, lebih teratur.</span>
            </aside>
        </div>
    </main>
</body>
</html>
