<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Housekeeper - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 border-bottom border-3 border-warning">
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
                <span class="badge text-bg-warning mb-1">MODUL HOUSEKEEPER</span>
                <h4 class="fw-bold mb-0">Kelola Data Housekeeper</h4>
                <small class="text-muted">Profil staf, area penanganan, shift, dan tugas kebersihan harian</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                    Total Staf: <strong>{{ $housekeepers->count() }}</strong>
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                <a href="{{ route('housekeeper.create') }}" class="btn btn-warning text-dark fw-semibold btn-sm">+ Tambah Housekeeper</a>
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
                <input type="text" id="searchHousekeeper" class="form-control form-control-sm" placeholder="Cari nama, no. HP, area penanganan, atau shift...">
            </div>
            <div class="col-md-4">
                <select id="filterStatusHk" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="cuti">Cuti</option>
                </select>
            </div>
        </div>

        <div class="card shadow-sm border-0 border-top border-4 border-warning">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>No. HP</th>
                                <th>Area Penanganan</th>
                                <th>Shift</th>
                                <th>Tugas Kebersihan Harian</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($housekeepers as $item)
                                <tr data-status="{{ $item->status }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->nama }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>{{ $item->area_penanganan }}</td>
                                    <td class="text-capitalize">{{ $item->shift }}</td>
                                    <td>{{ $item->tugas_kebersihan_harian }}</td>
                                    <td>
                                        <span class="badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ strtoupper($item->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('housekeeper.edit', $item->id) }}" class="btn btn-sm btn-outline-warning text-dark">Edit</a>
                                        <form action="{{ route('housekeeper.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data housekeeper.</td>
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
        const searchHk = document.getElementById('searchHousekeeper');
        const filterHk = document.getElementById('filterStatusHk');
        const rowsHk = document.querySelectorAll('table tbody tr[data-status]');

        function applyFilterHousekeeper() {
            const keyword = (searchHk?.value || '').toLowerCase().trim();
            const status = (filterHk?.value || '').toLowerCase();

            rowsHk.forEach((row) => {
                const text = row.innerText.toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();
                row.style.display = ((!keyword || text.includes(keyword)) && (!status || rowStatus === status)) ? '' : 'none';
            });
        }

        searchHk?.addEventListener('input', applyFilterHousekeeper);
        filterHk?.addEventListener('change', applyFilterHousekeeper);
    </script>
</body>
</html>