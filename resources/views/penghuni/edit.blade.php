<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penghuni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 680px;">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Data Penghuni</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penghuni.update', $penghuni->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $penghuni->nama_lengkap) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. KTP</label>
                        <input type="text" name="no_ktp" class="form-control" value="{{ old('no_ktp', $penghuni->no_ktp) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan', $penghuni->pekerjaan) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $penghuni->no_hp) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kontak Darurat</label>
                        <input type="text" name="kontak_darurat" class="form-control" value="{{ old('kontak_darurat', $penghuni->kontak_darurat) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hubungan Kontak Darurat</label>
                        <input type="text" name="hubungan_kontak_darurat" class="form-control" value="{{ old('hubungan_kontak_darurat', $penghuni->hubungan_kontak_darurat) }}" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>