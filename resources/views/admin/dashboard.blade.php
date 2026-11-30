<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Manajemen Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <span class="navbar-brand">Sistem Manajemen Kos — Panel Admin</span>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">Halo, {{ auth()->user()->name ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="text-center mb-4">
            <h3>Pilih Modul Pengelolaan</h3>
            <p class="text-muted">Silakan pilih bagian yang ingin dikelola hari ini</p>
        </div>

        <div class="row justify-content-center g-4">
        
        
            <div class="col-md-5">
                <div class="card shadow-sm h-100 text-center p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="card-title mb-3">Kelola Kamar</h4>
                            <p class="card-text text-muted">Tambah, ubah, dan pantau daftar kamar, tipe, fasilitas, serta harga sewa.</p>
                        </div>
                        <a href="{{ route('kamar.index') }}" class="btn btn-primary mt-3">Masuk ke Modul Kamar</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-5">
                <div class="card shadow-sm h-100 text-center p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="card-title mb-3">Kelola Penghuni</h4>
                            <p class="card-text text-muted">Kelola data penghuni kos, informasi kontak, dan penempatan kamar.</p>
                        </div>
                        <a href="{{ route('penghuni.index') }}" class="btn btn-success mt-3">Masuk ke Modul Penghuni</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>