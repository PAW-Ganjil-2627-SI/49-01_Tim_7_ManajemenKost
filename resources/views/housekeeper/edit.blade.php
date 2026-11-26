<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Housekeeper - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Edit Housekeeper</h4>
            <a href="{{ route('housekeeper.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('housekeeper.update', $housekeeper->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $housekeeper->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $housekeeper->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" required>
                        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area Penanganan</label>
                        <input type="text" name="area_penanganan" value="{{ old('area_penanganan', $housekeeper->area_penanganan) }}" class="form-control @error('area_penanganan') is-invalid @enderror" required>
                        @error('area_penanganan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Shift</label>
                            <select name="shift" class="form-select @error('shift') is-invalid @enderror" required>
                                <option value="pagi" {{ old('shift', $housekeeper->shift) === 'pagi' ? 'selected' : '' }}>Pagi</option>
                                <option value="siang" {{ old('shift', $housekeeper->shift) === 'siang' ? 'selected' : '' }}>Siang</option>
                                <option value="malam" {{ old('shift', $housekeeper->shift) === 'malam' ? 'selected' : '' }}>Malam</option>
                            </select>
                            @error('shift') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="aktif" {{ old('status', $housekeeper->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="cuti" {{ old('status', $housekeeper->status) === 'cuti' ? 'selected' : '' }}>Cuti</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tugas Kebersihan Harian</label>
                        <textarea name="tugas_kebersihan_harian" rows="3" class="form-control @error('tugas_kebersihan_harian') is-invalid @enderror" required>{{ old('tugas_kebersihan_harian', $housekeeper->tugas_kebersihan_harian) }}</textarea>
                        @error('tugas_kebersihan_harian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>