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
                        <form
                            action="{{ route('employee.bookings.store') }}"
                            method="POST"
                            data-today-wib="{{ $todayWib }}"
                            data-current-time-wib="{{ $currentTimeWib }}"
                            data-rate-per-hour="{{ \App\Models\Booking::RATE_PER_HOUR }}"
                        >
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
                                        <option value="{{ $room->id }}" {{ old('room_id', $selectedRoomId) == $room->id ? 'selected' : '' }}>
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
                                    min="{{ $todayWib }}"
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
                                    <select
                                        id="start_time"
                                        name="start_time"
                                        class="form-select @error('start_time') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">Pilih jam mulai</option>
                                        @for ($hour = 8; $hour <= 21; $hour++)
                                            @php($time = sprintf('%02d:00', $hour))
                                            <option
                                                value="{{ $time }}"
                                                {{ old('start_time') === $time ? 'selected' : '' }}
                                            >
                                                {{ $time }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="booking_duration" class="form-label">Durasi Pemesanan</label>
                                    <select
                                        id="booking_duration"
                                        name="duration"
                                        class="form-select @error('duration') is-invalid @enderror"
                                        aria-describedby="booking-duration-help"
                                        required
                                    >
                                        <option value="">Pilih durasi</option>
                                        @for ($duration = 1; $duration <= 14; $duration++)
                                            <option
                                                value="{{ $duration }}"
                                                {{ (string) old('duration', '1') === (string) $duration ? 'selected' : '' }}
                                            >
                                                {{ $duration }} jam
                                            </option>
                                        @endfor
                                    </select>
                                    <div id="booking-duration-help" class="form-text">
                                        Selesai pukul <strong id="booking-end-time">--:--</strong>.
                                        Tarif Rp{{ number_format(\App\Models\Booking::RATE_PER_HOUR, 0, ',', '.') }} per jam.
                                    </div>
                                    @error('duration')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="alert alert-primary d-flex justify-content-between align-items-center mb-4" role="status" aria-live="polite">
                                <span>Estimasi total pembayaran</span>
                                <strong id="booking-price-estimate">Pilih jam dan durasi</strong>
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

    <script>
        const bookingForm = document.querySelector('form[data-rate-per-hour]');
        const bookingDate = document.getElementById('booking_date');
        const startTime = document.getElementById('start_time');
        const duration = document.getElementById('booking_duration');
        const endTime = document.getElementById('booking-end-time');
        const priceEstimate = document.getElementById('booking-price-estimate');
        const todayWib = bookingForm.dataset.todayWib;
        const currentTimeWib = bookingForm.dataset.currentTimeWib;
        const ratePerHour = Number(bookingForm.dataset.ratePerHour);

        function updateBookingEstimate() {
            Array.from(startTime.options).forEach((option) => {
                option.disabled = option.value !== ''
                    && bookingDate.value === todayWib
                    && option.value <= currentTimeWib;
            });

            if (startTime.selectedOptions[0]?.disabled) {
                startTime.value = '';
            }

            const startHour = Number(startTime.value.slice(0, 2));
            const maximumDuration = startHour ? 22 - startHour : 0;

            Array.from(duration.options).forEach((option) => {
                option.disabled = option.value !== ''
                    && Number(option.value) > maximumDuration;
            });

            if (duration.selectedOptions[0]?.disabled) {
                duration.value = '';
            }

            const selectedDuration = Number(duration.value);

            if (!startHour || !selectedDuration) {
                endTime.textContent = '--:--';
                priceEstimate.textContent = 'Pilih jam dan durasi';
                return;
            }

            const endHour = String(startHour + selectedDuration).padStart(2, '0');
            endTime.textContent = `${endHour}:00`;
            priceEstimate.textContent = `Rp${new Intl.NumberFormat('id-ID').format(selectedDuration * ratePerHour)}`;
        }

        bookingDate.addEventListener('change', updateBookingEstimate);
        startTime.addEventListener('change', updateBookingEstimate);
        duration.addEventListener('change', updateBookingEstimate);
        updateBookingEstimate();
    </script>
</body>
</html>
