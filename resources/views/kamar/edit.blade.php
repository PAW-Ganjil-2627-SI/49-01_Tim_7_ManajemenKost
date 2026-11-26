<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Sistem Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 border-top border-4 border-success">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Edit Data Kamar</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Nomor Kamar</label>
                                <input type="text" name="nomor_kamar" class="form-control" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipe Kamar</label>
                                <input type="text" name="tipe_kamar" class="form-control" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Bulanan (Rp)</label>
                                <input type="number" name="harga_bulanan" class="form-control" value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fasilitas</label>
                                <textarea name="fasilitas" class="form-control" rows="3">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="terisi" {{ old('status', $kamar->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                    <option value="perbaikan" {{ old('status', $kamar->status) == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Update Kamar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>