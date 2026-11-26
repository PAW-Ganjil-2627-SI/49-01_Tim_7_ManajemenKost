<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Aset Kos - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 border-bottom border-3 border-info">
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
                <span class="badge text-bg-info mb-1">MODUL INVENTARIS</span>
                <h4 class="fw-bold mb-0">Kelola Inventaris Aset Kos</h4>
                <small class="text-muted">Master barang inventaris (AC, kasur, lemari, TV), merek, jumlah, dan kondisi fisik</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                    Total Unit: <strong>{{ $inventaris->sum('jumlah') }}</strong>
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                <a href="{{ route('inventaris.create') }}" class="btn btn-info text-dark fw-semibold btn-sm">+ Tambah Barang</a>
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
                <input type="text" id="searchInventaris" class="form-control form-control-sm" placeholder="Cari kode barang, nama barang, merek, atau lokasi...">
            </div>
            <div class="col-md-4">
                <select id="filterKondisi" class="form-select form-select-sm">
                    <option value="">Semua Kondisi Fisik</option>
                    <option value="baik">Baik</option>
                    <option value="perlu_perbaikan">Perlu Perbaikan</option>
                    <option value="rusak">Rusak</option>
                </select>
            </div>
        </div>

        <div class="card shadow-sm border-0 border-top border-4 border-info">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-info">
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Merek</th>
                                <th>Jumlah</th>
                                <th>Kondisi Fisik</th>
                                <th>Lokasi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inventaris as $item)
                                <tr data-kondisi="{{ $item->kondisi_fisik }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge text-bg-light border font-monospace">{{ $item->kode_barang }}</span></td>
                                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                    <td>{{ $item->merek ?? '-' }}</td>
                                    <td><strong>{{ $item->jumlah }}</strong> unit</td>
                                    <td>
                                        @php
                                            $badgeClass = match($item->kondisi_fisik) {
                                                'baik' => 'bg-success',
                                                'perlu_perbaikan' => 'bg-warning text-dark',
                                                default => 'bg-danger',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', strtoupper($item->kondisi_fisik)) }}</span>
                                    </td>
                                    <td>{{ $item->lokasi_penempatan }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('inventaris.edit', $item->id) }}" class="btn btn-sm btn-outline-info text-dark">Edit</a>
                                        <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data inventaris.</td>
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
        const searchInv = document.getElementById('searchInventaris');
        const filterKon = document.getElementById('filterKondisi');
        const rowsInv = document.querySelectorAll('table tbody tr[data-kondisi]');

        function applyFilterInventaris() {
            const keyword = (searchInv?.value || '').toLowerCase().trim();
            const kondisi = (filterKon?.value || '').toLowerCase();

            rowsInv.forEach((row) => {
                const text = row.innerText.toLowerCase();
                const rowKondisi = (row.dataset.kondisi || '').toLowerCase();
                row.style.display = ((!keyword || text.includes(keyword)) && (!kondisi || rowKondisi === kondisi)) ? '' : 'none';
            });
        }

        searchInv?.addEventListener('input', applyFilterInventaris);
        filterKon?.addEventListener('change', applyFilterInventaris);
    </script>
</body>
</html>