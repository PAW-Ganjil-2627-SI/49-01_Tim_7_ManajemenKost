<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
    <h2>Tambah Data Kamar</h2>
    
 
    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf 
        
        <div class="mb-3">
            <label class="form-label">Tipe Kamar</label>
            <input type="text" name="tipe" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kamar Kos</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fasilitas</label>
            <textarea name="fasilitas" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ukuran Ruangan</label>
            <textarea name="uk_ruangan" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <textarea name="harga" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        
        <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>