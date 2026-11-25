<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Pengguna - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand fw-semibold">Portal Pengguna Kos</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h4>
                <p class="text-muted mb-0">
                    Kamu login sebagai <strong>Pengguna</strong>. Halaman ini terpisah dari dashboard pengelolaan Admin (Penghuni & Kamar).
                </p>
            </div>
        </div>
    </div>
</body>
</html>