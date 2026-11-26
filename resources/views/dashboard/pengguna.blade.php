<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Pengguna - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('pengguna.dashboard') }}">Portal Pengguna Kos</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    Halo, <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Banner Selamat Datang -->
        <div class="card border-0 shadow-sm mb-4 bg-white">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge text-bg-primary mb-2">AKUN PENGGUNA / PENGHUNI</span>
                    <h3 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name ?? 'Pengguna' }}!</h3>
                    <p class="text-muted mb-0">
                        Email terdaftar: <strong>{{ auth()->user()->email ?? '-' }}</strong> &middot;
                        Pantau informasi staf penjaga kos, fasilitas, dan tata tertib dari halaman ini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Info -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-4 border-success h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Kamar Kos</div>
                        <div class="fs-3 fw-bold text-success">{{ $totalKamar ?? 0 }}</div>
                        <small class="text-muted">Unit kamar terdaftar</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-4 border-warning h-100">
                    <div class="card-body">
                        <div class="text-muted small">Housekeeper Aktif</div>
                        <div class="fs-3 fw-bold text-warning">{{ $housekeepers->count() }}</div>
                        <small class="text-muted">Staf siap membantu di area kos</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-4 border-info h-100">
                    <div class="card-body">
                        <div class="text-muted small">Fasilitas & Inventaris</div>
                        <div class="fs-3 fw-bold text-info">{{ $inventaris->sum('jumlah') }}</div>
                        <small class="text-muted">Total unit fasilitas tersedia</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Daftar Housekeeper / Penjaga Kos -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Staf Housekeeper & Penjaga Kos Aktif</h6>
                        <span class="badge text-bg-warning">Bantuan & Kebersihan</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Staf</th>
                                        <th>No. HP</th>
                                        <th>Area</th>
                                        <th>Shift</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($housekeepers as $hk)
                                        <tr>
                                            <td class="fw-semibold">{{ $hk->nama }}</td>
                                            <td>{{ $hk->no_hp }}</td>
                                            <td>{{ $hk->area_penanganan }}</td>
                                            <td class="text-capitalize">
                                                <span class="badge text-bg-light border text-dark">{{ $hk->shift }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada data housekeeper aktif.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi & Tata Tertib Kos -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Tata Tertib & Info Kos</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0">
                                <strong>Jam Kunjungan Tamu:</strong> Maksimal pukul 22.00 WIB di area ruang bersama.
                            </li>
                            <li class="list-group-item px-0">
                                <strong>Kebersihan:</strong> Buang sampah pada tempatnya dan hubungi housekeeper sesuai shift jika ada kendala.
                            </li>
                            <li class="list-group-item px-0">
                                <strong>Fasilitas Bersama:</strong> Matikan listrik, AC, dan keran air saat meninggalkan kamar.
                            </li>
                            <li class="list-group-item px-0">
                                <strong>Pembayaran:</strong> Konfirmasi pembayaran kos dilakukan melalui admin sebelum tanggal jatuh tempo.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Daftar Fasilitas / Inventaris Kos -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Daftar Fasilitas & Inventaris Kos</h6>
                        <span class="badge text-bg-info">Info Aset</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Barang</th>
                                        <th>Merek</th>
                                        <th>Jumlah</th>
                                        <th>Kondisi</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($inventaris as $inv)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-semibold">{{ $inv->nama_barang }}</td>
                                            <td>{{ $inv->merek ?? '-' }}</td>
                                            <td>{{ $inv->jumlah }} unit</td>
                                            <td>
                                                @php
                                                    $badgeClass = match($inv->kondisi_fisik) {
                                                        'baik' => 'bg-success',
                                                        'perlu_perbaikan' => 'bg-warning text-dark',
                                                        default => 'bg-danger',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', strtoupper($inv->kondisi_fisik)) }}</span>
                                            </td>
                                            <td>{{ $inv->lokasi_penempatan }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Belum ada data fasilitas/inventaris.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>