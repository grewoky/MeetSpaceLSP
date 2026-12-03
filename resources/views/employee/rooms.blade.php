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

        <form method="GET" action="{{ route('employee.rooms') }}" class="mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="room-search" class="form-label">Cari ruangan</label>
                    <input
                        id="room-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Nama, lokasi, atau deskripsi"
                    >
                    @error('search')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="room-status" class="form-label">Status ruangan</label>
                    <select id="room-status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                        <option value="maintenance" @selected(request('status') === 'maintenance')>Dalam perbaikan</option>
                    </select>
                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="room-sort" class="form-label">Urutkan</label>
                    <select id="room-sort" name="sort" class="form-select">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Tanggal terbaru</option>
                        <option value="oldest" @selected(request('sort') === 'oldest')>Tanggal terlama</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                        <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
                        <option value="capacity_asc" @selected(request('sort') === 'capacity_asc')>Kapasitas terkecil</option>
                        <option value="capacity_desc" @selected(request('sort') === 'capacity_desc')>Kapasitas terbesar</option>
                    </select>
                    @error('sort')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if (request()->hasAny(['search', 'status', 'sort']))
                    <a href="{{ route('employee.rooms') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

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
                            <h5 class="fw-bold">{{ request()->hasAny(['search', 'status']) ? 'Tidak Ada Hasil Pencarian' : 'Belum Ada Ruangan' }}</h5>
                            <p class="text-secondary mb-0">
                                {{ request()->hasAny(['search', 'status']) ? 'Coba ubah pencarian atau filter Anda.' : 'Saat ini belum ada ruang meeting yang terdaftar.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse

        </div>

        <x-list-pagination :items="$rooms" label="ruangan" />
    </main>
    </x-employee-layout>
</body>
</html>
