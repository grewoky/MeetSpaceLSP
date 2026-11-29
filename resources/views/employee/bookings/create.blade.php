<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Pemesanan Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">
        <div class="ms-page-header">
            <div>
                <h1 class="ms-page-title">Pemesanan Ruang Meeting</h1>
                <p class="ms-page-description">Isi detail jadwal untuk mengajukan pemesanan ruangan.</p>
            </div>
            <a href="{{ route('employee.rooms') }}" class="btn btn-outline-primary">
                Kembali ke Daftar Ruangan
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <section class="card border-0 shadow-sm ms-form-card" aria-label="Formulir pemesanan ruangan">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('employee.bookings.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label for="room_id" class="form-label">Pilih Ruangan</label>
                                <select
                                    id="room_id"
                                    name="room_id"
                                    class="form-select @error('room_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Pilih ruang meeting</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                            {{ $room->name }} - {{ $room->capacity }} orang ({{ $room->location }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="booking_date" class="form-label">Tanggal Pemesanan</label>
                                <input
                                    id="booking_date"
                                    type="date"
                                    name="booking_date"
                                    class="form-control @error('booking_date') is-invalid @enderror"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('booking_date') }}"
                                    required
                                >
                                @error('booking_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="start_time" class="form-label">Jam Mulai</label>
                                    <input
                                        id="start_time"
                                        type="time"
                                        name="start_time"
                                        class="form-control @error('start_time') is-invalid @enderror"
                                        value="{{ old('start_time') }}"
                                        required
                                    >
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="booking_duration" class="form-label">Durasi Pemesanan</label>
                                    <input
                                        id="booking_duration"
                                        type="text"
                                        class="form-control"
                                        value="2 jam"
                                        aria-describedby="booking-duration-help"
                                        readonly
                                    >
                                    <div id="booking-duration-help" class="form-text">
                                        Jam selesai dihitung otomatis oleh sistem.
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mb-4" role="status">
                                Pengajuan pemesanan akan menunggu persetujuan Admin.
                            </div>

                            <div class="d-grid d-sm-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    Ajukan Pemesanan
                                </button>
                                <a href="{{ route('employee.rooms') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>
    </x-employee-layout>
</body>
</html>
