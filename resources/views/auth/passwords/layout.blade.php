<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>@yield('title', 'Pemulihan Kata Sandi - MeetSpace')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ms-auth-page">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-5">
                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <a class="d-inline-flex mb-4" href="{{ route('home') }}" aria-label="Kembali ke beranda MeetSpace">
                            <x-meetspace-logo />
                        </a>

                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
