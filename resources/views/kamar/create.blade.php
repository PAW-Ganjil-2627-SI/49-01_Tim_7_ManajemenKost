<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 border-top border-4 border-success">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Tambah Data Kamar</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('kamar.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nomor Kamar</label>
                                <input type="text" name="nomor_kamar" class="form-control" value="{{ old('nomor_kamar') }}" placeholder="Contoh: A-01" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipe Kamar</label>
                                <input type="text" name="tipe_kamar" class="form-control" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Standar / AC / VIP" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Bulanan (Rp)</label>
                                <input type="number" name="harga_bulanan" class="form-control" value="{{ old('harga_bulanan') }}" placeholder="Contoh: 1200000" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fasilitas</label>
                                <textarea name="fasilitas" class="form-control" rows="3" placeholder="Contoh: Kasur, Lemari, Meja Belajar, Kamar Mandi Dalam">{{ old('fasilitas') }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                    <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Simpan Kamar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>