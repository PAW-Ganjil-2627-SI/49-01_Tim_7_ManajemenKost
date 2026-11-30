<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>Edit Data Kamar</h2>

       
        <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tipe Kamar</label>
                <input type="text" name="tipe" class="form-control" value="{{ $kamar->tipe }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Kamar Kos</label>
                <input type="text" name="nama" class="form-control" value="{{ $kamar->nama }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fasilitas</label>
                <textarea name="fasilitas" class="form-control" rows="3" required>{{ $kamar->fasilitas }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ukuran Ruangan</label>
                <input type="text" name="uk_ruangan" class="form-control" value="{{ $kamar->uk_ruangan }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="text" name="harga" class="form-control" value="{{ $kamar->harga }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>