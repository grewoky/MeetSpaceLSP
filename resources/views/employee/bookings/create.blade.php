<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('employee.dashboard') }}">
                MeetSpace
            </a>

            <a href="{{ route('employee.rooms') }}" class="btn btn-light btn-sm">
                Kembali ke Daftar Ruangan
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Booking Ruang Meeting</h2>
            <p class="text-secondary">
                Isi formulir berikut untuk mengajukan pemesanan ruangan.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <form action="{{  route('employee.bookings.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Pilih Ruangan
                                </label>

                                <select name="room_id" class="form-select" required>
                                    <option value="">-- Pilih Ruangan --</option>

                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}"
                                            {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                            {{ $room->name }} - {{ $room->capacity }} orang ({{ $room->location }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Tanggal Booking
                                </label>

                                <input type="date"
                                       name="booking_date"
                                       class="form-control"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('booking_date') }}"
                                       required>
                            </div>

                            <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jam Mulai
                        </label>

                        <input type="time"
                            name="start_time"
                            class="form-control"
                            value="{{ old('start_time') }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Durasi Booking
                        </label>

                        <input type="text"
                            class="form-control"
                            value="2 Jam (Otomatis)"
                            readonly>

                        <small class="text-muted">
                            Jam selesai dihitung otomatis oleh sistem.
                        </small>
                    </div>
                </div>

                            <div class="alert alert-info">
                                <small>
                                    Permintaan booking akan menunggu verifikasi Admin.
                                </small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    Ajukan Booking
                                </button>

                                <a href="{{ route('employee.rooms') }}"
                                   class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
