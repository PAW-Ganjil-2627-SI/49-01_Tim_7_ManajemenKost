<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Dashboard Admin Kos</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">
                    Halo, <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-3">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Pilih Modul Pengelolaan</h3>
            <p class="text-muted mb-0">Silakan pilih menu yang ingin kamu kelola setelah login.</p>
        </div>

        <div class="row g-4">
            <!-- Kartu Pilihan: Modul Penghuni -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">Modul Penghuni</span>
                                <span class="text-muted small">Total: <strong>{{ $totalPenghuni }}</strong> data</span>
                            </div>
                            <h4 class="card-title fw-bold mt-2">Kelola Data Penghuni</h4>
                            <p class="card-text text-muted">
                                Lihat daftar penghuni kos, tambah data penghuni baru, ubah informasi/kontak darurat, dan hapus data penghuni.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('penghuni.index') }}" class="btn btn-primary w-100">
                                Masuk ke Menu Penghuni
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Pilihan: Modul Kamar -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success">Modul Kamar</span>
                                <span class="text-muted small">Total: <strong>{{ $totalKamar }}</strong> data</span>
                            </div>
                            <h4 class="card-title fw-bold mt-2">Kelola Data Kamar</h4>
                            <p class="card-text text-muted">
                                Akses halaman manajemen kamar kos untuk melihat status ketersediaan, menambah, mengubah, atau menghapus data kamar.
                            </p>
                        </div>
                        <div class="mt-4">
                            @if (\Illuminate\Support\Facades\Route::has('kamar.index'))
                                <a href="{{ route('kamar.index') }}" class="btn btn-success w-100">
                                    Masuk ke Menu Kamar
                                </a>
                            @else
                                <a href="{{ url('/kamar') }}" class="btn btn-success w-100">
                                    Masuk ke Menu Kamar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>