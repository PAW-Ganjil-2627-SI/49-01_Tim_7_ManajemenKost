<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penghuni Kos - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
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

    <div class="container py-2" style="max-width: 780px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <span class="badge text-bg-primary mb-1">MODUL PENGHUNI</span>
                <h4 class="fw-bold mb-0">Form Tambah Penghuni Kos</h4>
                <small class="text-muted">Lengkapi identitas penghuni dan kontak darurat</small>
            </div>
            <a href="{{ route('penghuni.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        </div>

        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="card-body p-4">
                <form action="{{ route('penghuni.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label fw-medium">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}"
                            placeholder="Masukkan nama lengkap penghuni"
                            class="form-control @error('nama_lengkap') is-invalid @enderror"
                            required
                        >
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="no_ktp" class="form-label fw-medium">
                                No KTP <span class="text-danger small fw-normal">*Hanya angka</span>
                            </label>
                            <input
                                type="text"
                                id="no_ktp"
                                name="no_ktp"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                value="{{ old('no_ktp') }}"
                                placeholder="Contoh: 3201012345670001"
                                class="form-control @error('no_ktp') is-invalid @enderror"
                                required
                            >
                            @error('no_ktp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan" class="form-label fw-medium">Pekerjaan</label>
                            <input
                                type="text"
                                id="pekerjaan"
                                name="pekerjaan"
                                value="{{ old('pekerjaan') }}"
                                placeholder="Contoh: Mahasiswa / Karyawan"
                                class="form-control @error('pekerjaan') is-invalid @enderror"
                                required
                            >
                            @error('pekerjaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label fw-medium">
                                No HP <span class="text-danger small fw-normal">*Hanya angka</span>
                            </label>
                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                value="{{ old('no_hp') }}"
                                placeholder="Contoh: 081234567890"
                                class="form-control @error('no_hp') is-invalid @enderror"
                                required
                            >
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kontak_darurat" class="form-label fw-medium">
                                Kontak Darurat (No HP) <span class="text-danger small fw-normal">*Hanya angka</span>
                            </label>
                            <input
                                type="text"
                                id="kontak_darurat"
                                name="kontak_darurat"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                value="{{ old('kontak_darurat') }}"
                                placeholder="Contoh: 081298765432"
                                class="form-control @error('kontak_darurat') is-invalid @enderror"
                                required
                            >
                            @error('kontak_darurat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="hubungan_kontak_darurat" class="form-label fw-medium">Hubungan Kontak Darurat</label>
                        <select
                            id="hubungan_kontak_darurat"
                            name="hubungan_kontak_darurat"
                            class="form-select @error('hubungan_kontak_darurat') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Hubungan --</option>
                            @foreach (['Orang Tua', 'Wali', 'Saudara Kandung', 'Pasangan', 'Lainnya'] as $hubungan)
                                <option value="{{ $hubungan }}" {{ old('hubungan_kontak_darurat') === $hubungan ? 'selected' : '' }}>
                                    {{ $hubungan }}
                                </option>
                            @endforeach
                        </select>
                        @error('hubungan_kontak_darurat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('penghuni.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-success fw-semibold px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>