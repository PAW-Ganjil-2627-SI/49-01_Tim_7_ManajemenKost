<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penghuni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('penghuni.index') }}">Sistem Kos</a>
            <div class="d-flex gap-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Data Penghuni</h3>
            <a href="{{ route('penghuni.create') }}" class="btn btn-primary">+ Tambah Penghuni</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Lengkap</th>
                                <th>No. KTP</th>
                                <th>Pekerjaan</th>
                                <th>No. HP</th>
                                <th>Kontak Darurat</th>
                                <th>Hubungan</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penghunis as $index => $penghuni)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $penghuni->nama_lengkap }}</td>
                                    <td>{{ $penghuni->no_ktp }}</td>
                                    <td>{{ $penghuni->pekerjaan }}</td>
                                    <td>{{ $penghuni->no_hp }}</td>
                                    <td>{{ $penghuni->kontak_darurat }}</td>
                                    <td>{{ $penghuni->hubungan_kontak_darurat }}</td>
                                    <td>
                                        <a href="{{ route('penghuni.edit', $penghuni->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('penghuni.destroy', $penghuni->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data penghuni.</td>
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