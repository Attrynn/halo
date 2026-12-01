<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Toko</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar app-navbar">
        <div class="container">
            <a class="navbar-brand app-brand" href="{{ route('products.index') }}">
                <span class="app-brand-name">Toko</span>
                <span class="app-brand-divider" aria-hidden="true"></span>
                <span class="app-brand-subtitle">Product Management</span>
            </a>
            <div class="navbar-nav">
                <a class="nav-link app-nav-link active" href="{{ route('products.index') }}" aria-current="page">Produk</a>
            </div>
        </div>
    </nav>

    <main class="app-main">
        <div class="container">
            @if (session('success'))
                <div class="alert app-alert" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="app-footer">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>Toko — Product Management</span>
            <span>&copy; {{ date('Y') }}</span>
        </div>
    </footer>
</body>
</html>
