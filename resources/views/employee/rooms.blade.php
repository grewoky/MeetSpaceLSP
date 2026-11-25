<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('employee.dashboard') }}">
                MeetSpace
            </a>

            <div class="ms-auto">
                <a href="{{ route('employee.dashboard') }}" class="btn btn-light btn-sm">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Daftar Ruangan Meeting</h2>
            <p class="text-secondary">
                Temukan ruang meeting yang sesuai dengan kebutuhan Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">

                        @if ($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}"
                                 class="card-img-top"
                                 alt="Foto {{ $room->name }}"
                                 style="width: 100%; height: 210px; object-fit: contain; background-color: #f8f9fa;">
                        @else
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center"
                                 style="height: 210px;">
                                <span class="text-secondary">Foto belum tersedia</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold mb-0">
                                    {{ $room->name }}
                                </h5>

                                @if ($room->status === 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Maintenance</span>
                                @endif
                            </div>

                            <p class="text-secondary small">
                                {{ $room->description }}
                            </p>

                            <div class="mt-auto">
                                <p class="mb-1">
                                    <strong>Kapasitas:</strong>
                                    {{ $room->capacity }} orang
                                </p>

                                <p class="mb-0">
                                    <strong>Lokasi:</strong>
                                    {{ $room->location }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <h5 class="fw-bold">Belum Ada Ruangan</h5>
                            <p class="text-secondary mb-0">
                                Saat ini belum ada ruangan meeting yang terdaftar.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse

        </div>

    </div>

</body>
</html>
