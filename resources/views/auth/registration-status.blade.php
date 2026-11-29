<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Status Pendaftaran - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ms-auth-page">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-5">
                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <a class="d-inline-flex mb-4" href="{{ route('home') }}" aria-label="Kembali ke beranda MeetSpace">
                            <x-meetspace-logo />
                        </a>

                        <h1 class="h3 fw-bold">Periksa Status Pendaftaran</h1>
                        <p class="text-secondary mb-4">
                            Masukkan alamat email dan kata sandi yang digunakan saat mendaftar.
                        </p>

                        @if (isset($registrationStatus))
                            @php
                                $statusMessage = match ($registrationStatus) {
                                    'pending' => ['Menunggu Persetujuan', 'warning'],
                                    'approved' => ['Disetujui', 'success'],
                                    'rejected' => ['Ditolak', 'danger'],
                                    default => ['Status Belum Tersedia', 'secondary'],
                                };
                            @endphp

                            <div class="alert alert-{{ $statusMessage[1] }}" role="status">
                                Status pendaftaran Anda: <strong>{{ $statusMessage[0] }}</strong>.
                                @if ($registrationStatus === 'rejected')
                                    Silakan hubungi Admin untuk informasi lebih lanjut.
                                @elseif ($registrationStatus === 'pending')
                                    Silakan menunggu persetujuan Admin.
                                @endif
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('registration-status.check') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Periksa Status</button>
                        </form>

                        <p class="text-center small mt-4 mb-0">
                            <a href="{{ route('login') }}" class="text-decoration-none">Kembali ke halaman masuk</a>
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
