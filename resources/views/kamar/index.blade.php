<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 border-bottom border-3 border-success">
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
                <span class="badge text-bg-success mb-1">MODUL KAMAR</span>
                <h4 class="fw-bold mb-0">Kelola Data Kamar</h4>
                <small class="text-muted">Daftar kamar kos, tipe, tarif bulanan, fasilitas, dan status ketersediaan</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                    Total Kamar: <strong>{{ $kamars->count() }}</strong>
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                <a href="{{ route('kamar.create') }}" class="btn btn-success btn-sm">+ Tambah Kamar</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <input type="text" id="searchKamar" class="form-control form-control-sm" placeholder="Cari nomor kamar, tipe, atau fasilitas...">
            </div>
            <div class="col-md-4">
                <select id="filterStatusKamar" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="terisi">Terisi</option>
                    <option value="perbaikan">Perbaikan</option>
                </select>
            </div>
        </div>

        <div class="card shadow-sm border-0 border-top border-4 border-success">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>#</th>
                                <th>No. Kamar</th>
                                <th>Tipe Kamar</th>
                                <th>Harga / Bulan</th>
                                <th>Fasilitas</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kamars as $item)
                                <tr data-status="{{ $item->status }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $item->nomor_kamar }}</td>
                                    <td>{{ $item->tipe_kamar }}</td>
                                    <td>Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }}</td>
                                    <td>{{ $item->fasilitas ?? '-' }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($item->status) {
                                                'tersedia' => 'bg-success',
                                                'terisi' => 'bg-primary',
                                                default => 'bg-warning text-dark',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ strtoupper($item->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('kamar.edit', $item->id) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                        <form action="{{ route('kamar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchKmr = document.getElementById('searchKamar');
        const filterKmr = document.getElementById('filterStatusKamar');
        const rowsKmr = document.querySelectorAll('table tbody tr[data-status]');

        function applyFilterKamar() {
            const keyword = (searchKmr?.value || '').toLowerCase().trim();
            const status = (filterKmr?.value || '').toLowerCase();

            rowsKmr.forEach((row) => {
                const text = row.innerText.toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();
                row.style.display = ((!keyword || text.includes(keyword)) && (!status || rowStatus === status)) ? '' : 'none';
            });
        }

        searchKmr?.addEventListener('input', applyFilterKamar);
        filterKmr?.addEventListener('change', applyFilterKamar);
    </script>
</body>
</html>