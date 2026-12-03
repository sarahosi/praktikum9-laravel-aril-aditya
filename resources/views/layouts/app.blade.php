<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan') | Aril - 2501010051</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <nav class="nav border-bottom mb-4">
            <a class="nav-link" href="/">Beranda</a>
            <a class="nav-link" href="/buku">Buku</a>
            <a class="nav-link" href="/kontak">Kontak</a>
        </nav>

        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        @yield('content')

        <footer class="border-top mt-5 py-3 text-muted small">
            Praktikum 9 — I Kadek Aril Aditya — 2501010051
        </footer>
    </div>
</body>

</html>
