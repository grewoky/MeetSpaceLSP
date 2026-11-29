<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>

    <main class="container py-5 ms-page-content">

        <div class="ms-page-header">
            <div>
                <h3 class="ms-page-title">Pengumuman</h3>
                <p class="ms-page-description">Informasi terbaru dari Admin MeetSpace.</p>
            </div>
        </div>

        @forelse ($announcements as $announcement)

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    @if ($announcement->image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $announcement->image) }}"
                                alt="Gambar Pengumuman"
                                class="img-fluid rounded-3 ms-announcement-image"
                            >
                        </div>
                    @endif

                    <h5 class="fw-bold">
                        {{ $announcement->title }}
                    </h5>

                    <p class="text-secondary mb-3 ms-announcement-content">
                        {{ $announcement->content }}
                    </p>

                    <small class="text-muted">
                        Dipublikasikan pada
                        {{ $announcement->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                    </small>

                </div>
            </div>

        @empty

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body ms-empty-state">
                    <h5>Belum Ada Pengumuman</h5>
                    <p class="mb-0">
                        Saat ini belum ada informasi atau pengumuman terbaru.
                    </p>
                </div>
            </div>

        @endforelse

    </main>
    </x-employee-layout>
</body>
</html>
