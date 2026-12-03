<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruangan - MeetSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h2 class="ms-page-title">Daftar Ruang Meeting</h2>
                <p class="ms-page-description">Temukan ruang meeting yang sesuai dengan kebutuhan Anda.</p>
            </div>
            <a href="{{ route('employee.bookings.create') }}" class="btn btn-primary">
                Ajukan Pemesanan
            </a>
        </div>

        <div class="row g-4">

            @forelse ($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">

                        @if ($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}"
                                 class="ms-room-image"
                                 alt="Foto {{ $room->name }}">
                        @else
                            <div class="ms-room-image-placeholder d-flex align-items-center justify-content-center">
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
                                    <span class="badge bg-secondary">Dalam Perbaikan</span>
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
                                @if ($room->status === 'available')
                                    <a href="{{ route('employee.bookings.create', ['room_id' => $room->id]) }}" class="btn btn-outline-primary btn-sm mt-3">
                                        Pesan Ruangan
                                    </a>
                                @endif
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
                                Saat ini belum ada ruang meeting yang terdaftar.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse

        </div>

    </main>
    </x-employee-layout>
</body>
</html>
