<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penghuni Kos - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 border-bottom border-3 border-primary">
        <div class="container">
            <a href="{{ route('dashboard') }}" class="navbar-brand fw-semibold">Dashboard Admin Kos</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">Halo, <strong>{{ auth()->user()->name ?? 'Admin' }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-2">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <span class="badge text-bg-primary mb-1">MODUL PENGHUNI</span>
                <h4 class="fw-bold mb-0">Kelola Data Penghuni Kos</h4>
                <small class="text-muted">Daftar penghuni, identitas, kontak, dan kontak darurat</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                    Total Penghuni: <strong>{{ $penghunis->count() }}</strong>
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                <a href="{{ route('penghuni.create') }}" class="btn btn-primary btn-sm fw-semibold">+ Tambah Penghuni</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>Nama Lengkap</th>
                                <th>No. KTP</th>
                                <th>Pekerjaan</th>
                                <th>No. HP</th>
                                <th>Kontak Darurat</th>
                                <th>Hubungan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penghunis as $penghuni)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $penghuni->nama_lengkap }}</td>
                                    <td><span class="font-monospace small">{{ $penghuni->no_ktp }}</span></td>
                                    <td>{{ $penghuni->pekerjaan }}</td>
                                    <td>{{ $penghuni->no_hp }}</td>
                                    <td>{{ $penghuni->kontak_darurat }}</td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-light border">
                                            {{ $penghuni->hubungan_kontak_darurat }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if (\Illuminate\Support\Facades\Route::has('penghuni.edit'))
                                            <a href="{{ route('penghuni.edit', $penghuni->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        @endif
                                        @if (\Illuminate\Support\Facades\Route::has('penghuni.destroy'))
                                            <form action="{{ route('penghuni.destroy', $penghuni->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data penghuni ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data penghuni kos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>