
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-sm rounded-4 w-100" style="max-width: 480px;">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">MeetSpace</h2>
                    <h4 class="fw-semibold mt-3">Buat Akun Baru</h4>
                    <p class="text-secondary mb-0">
                        Daftarkan akun karyawan untuk menggunakan MeetSpace.
                    </p>
                </div>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Password
                        </label>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Konfirmasi Password
                        </label>
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-secondary mb-0">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">
                            Login
                        </a>
                    </p>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-secondary text-decoration-none small">
                        &larr; Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
