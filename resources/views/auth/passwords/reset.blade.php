@extends('auth.passwords.layout')

@section('title', 'Atur Ulang Password - MeetSpace')

@section('content')
    <h1 class="h3 fw-bold">Buat Kata Sandi Baru</h1>
    <p class="text-secondary mb-4">Gunakan kata sandi baru untuk masuk ke akun MeetSpace Anda.</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                autocomplete="email"
                required
                readonly
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi Baru</label>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                autocomplete="new-password"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password-confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
            <input
                type="password"
                class="form-control"
                id="password-confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Simpan Password Baru
        </button>
    </form>

    <p class="text-center small mt-4 mb-0">
        <a href="{{ route('login') }}" class="text-decoration-none">Kembali ke halaman masuk</a>
    </p>
@endsection
