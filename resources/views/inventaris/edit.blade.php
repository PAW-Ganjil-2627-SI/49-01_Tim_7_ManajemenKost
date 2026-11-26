<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventaris - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Edit Barang Inventaris</h4>
            <a href="{{ route('inventaris.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('inventaris.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang) }}" class="form-control @error('kode_barang') is-invalid @enderror" required>
                            @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" class="form-control @error('nama_barang') is-invalid @enderror" required>
                            @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Merek</label>
                            <input type="text" name="merek" value="{{ old('merek', $item->merek) }}" class="form-control @error('merek') is-invalid @enderror">
                            @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $item->jumlah) }}" class="form-control @error('jumlah') is-invalid @enderror" required>
                            @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Kondisi Fisik</label>
                            <select name="kondisi_fisik" class="form-select @error('kondisi_fisik') is-invalid @enderror" required>
                                <option value="baik" {{ old('kondisi_fisik', $item->kondisi_fisik) === 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="perlu_perbaikan" {{ old('kondisi_fisik', $item->kondisi_fisik) === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                <option value="rusak" {{ old('kondisi_fisik', $item->kondisi_fisik) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('kondisi_fisik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi Penempatan</label>
                            <input type="text" name="lokasi_penempatan" value="{{ old('lokasi_penempatan', $item->lokasi_penempatan) }}" class="form-control @error('lokasi_penempatan') is-invalid @enderror" required>
                            @error('lokasi_penempatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>