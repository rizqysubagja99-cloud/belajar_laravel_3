<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-shop"></i> Toko App
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="{{ route('products.index') }}">
                    <i class="bi bi-box"></i> Produk
                </a>
                <a class="nav-link text-white" href="{{ route('categories.index') }}">
                    <i class="bi bi-tag"></i> Kategori
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4 content-area">
        @yield('content')
    </div>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center">
                <span class="text-muted small">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <span class="text-muted small ms-auto">Laravel {{ app()->version() }} - PHP {{ PHP_VERSION }}</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
