
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeetSpace - Meeting Room Booking</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="/">
                Meet<span class="text-primary">Space</span>
            </a>

            <div class="ms-auto d-flex gap-2">
                <a href="{{  route('login') }}" class="btn btn-outline-primary px-4">
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary px-4">
                    Register
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-light py-5">
        <div class="container py-5">
            <div class="row align-items-center">

                <div class="col-lg-7">
                    <span class="badge bg-primary-subtle text-primary mb-3">
                        Meeting Room Reservation System
                    </span>

                    <h1 class="display-4 fw-bold mb-4">
                        Find Your Perfect
                        <span class="text-primary">Meeting Space.</span>
                    </h1>

                    <p class="lead text-secondary mb-4">
                        Reservasi ruang meeting menjadi lebih mudah,
                        praktis, dan terorganisir bersama MeetSpace.
                        Temukan ruangan yang sesuai dengan kebutuhan
                        pertemuan Anda.
                    </p>

                    <a href="#" class="btn btn-primary btn-lg px-4">
                        Explore Meeting Rooms
                    </a>
                </div>

                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                Welcome to MeetSpace
                            </h5>

                            <p class="text-secondary mb-4">
                                Your meeting, our space.
                            </p>

                            <div class="bg-light rounded p-3 mb-3">
                                <h6 class="fw-bold mb-1">
                                    Easy Reservation
                                </h6>
                                <small class="text-secondary">
                                    Pesan ruangan meeting dengan mudah.
                                </small>
                            </div>

                            <div class="bg-light rounded p-3 mb-3">
                                <h6 class="fw-bold mb-1">
                                    Organized Booking
                                </h6>
                                <small class="text-secondary">
                                    Pantau status reservasi Anda.
                                </small>
                            </div>

                            <div class="bg-light rounded p-3">
                                <h6 class="fw-bold mb-1">
                                    Payment Confirmation
                                </h6>
                                <small class="text-secondary">
                                    Konfirmasi pembayaran secara praktis.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-white border-top">
        <div class="container text-center">
            <small class="text-secondary">
                &copy; {{ date('Y') }} MeetSpace. All rights reserved.
            </small>
        </div>
    </footer>

</body>
</html>
