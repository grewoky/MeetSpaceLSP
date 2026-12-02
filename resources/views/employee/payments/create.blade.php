<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Pembayaran Pemesanan</h3>
                <p class="ms-page-description">Silakan lakukan pembayaran dan unggah bukti pembayaran Anda.</p>
            </div>
        </div>

        <div class="row g-4">

            <!-- Informasi Pemesanan -->
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Detail Pemesanan</h5>

                        <p class="mb-2">
                            <strong>Ruangan:</strong>
                            {{ $booking->room->name }}
                        </p>

                        <p class="mb-2">
                            <strong>Tanggal:</strong>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                        </p>

                        <p class="mb-2">
                            <strong>Waktu:</strong>
                            {{ substr($booking->start_time, 0, 5) }}
                            -
                            {{ substr($booking->end_time, 0, 5) }}
                        </p>

                        <hr>

                        <p class="text-secondary mb-1">Total Pembayaran</p>
                        <h3 class="fw-bold text-primary">
                            Rp{{ number_format((float) $booking->amountForDisplay(), 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

            <!-- QRIS dan Formulir Pembayaran -->
            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-center">

                        <h5 class="fw-bold mb-2">Pembayaran melalui QRIS</h5>

                        <p class="text-secondary">
                            QRIS ini digunakan sebagai simulasi pembayaran manual, bukan payment gateway.
                            Bayarkan nominal yang tertera, lalu unggah bukti transaksi untuk diverifikasi Admin.
                        </p>

                        <img
                            src="{{ asset('images/qris.png') }}"
                            alt="QRIS MeetSpace"
                            class="img-fluid rounded-3 mb-3 ms-qris-image"
                        >

                        <div class="alert alert-info text-start">
                            Setelah melakukan pembayaran, unggah bukti
                            transaksi untuk diverifikasi oleh Admin.
                        </div>

                        <hr>

                        <form
                            action="{{ route('employee.payments.store', $booking->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="text-start"
                        >
                            @csrf

                            <label for="payment_proof" class="form-label fw-semibold">
                                Unggah Bukti Pembayaran
                            </label>

                            <input
                                type="file"
                                name="payment_proof"
                                id="payment_proof"
                                class="form-control"
                                accept="image/*"
                                required
                            >

                            <small class="text-secondary">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                            @error('payment_proof')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <button type="submit" class="btn btn-primary w-100 mt-4">
                                Kirim Bukti Pembayaran
                            </button>

                            <a href="{{ route('employee.bookings.index') }}"
                               class="btn btn-outline-secondary w-100 mt-2">
                                Kembali
                            </a>
                        </form>

                    </div>
                </div>
            </div>

        </div>

    </main>
    </x-employee-layout>
</body>
</html>
