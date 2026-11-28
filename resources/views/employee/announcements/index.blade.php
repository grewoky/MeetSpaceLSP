<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('employee.dashboard') }}">
                MeetSpace
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    {{ Auth::user()->name }}
                </span>

                <a href="{{ route('employee.dashboard') }}"
                   class="btn btn-outline-light btn-sm">
                    Dashboard
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <h3 class="fw-bold">Pengumuman</h3>
            <p class="text-secondary">
                Informasi terbaru dari administrator MeetSpace.
            </p>
        </div>

        @forelse ($announcements as $announcement)

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    @if ($announcement->image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $announcement->image) }}"
                                alt="Gambar Pengumuman"
                                class="img-fluid rounded-3"
                                style="max-height: 300px; width: 100%; object-fit: contain;"
                            >
                        </div>
                    @endif

                    <h5 class="fw-bold">
                        {{ $announcement->title }}
                    </h5>

                    <p class="text-secondary mb-3" style="white-space: pre-line;">
                        {{ $announcement->content }}
                    </p>

                    <small class="text-muted">
                        Dipublikasikan pada
                        {{ $announcement->created_at->format('d M Y, H:i') }}
                    </small>

                </div>
            </div>

        @empty

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5 text-center">
                    <h5 class="fw-bold">Belum Ada Pengumuman</h5>
                    <p class="text-secondary mb-0">
                        Saat ini belum ada informasi atau pengumuman terbaru.
                    </p>
                </div>
            </div>

        @endforelse

    </main>

</body>
</html>
