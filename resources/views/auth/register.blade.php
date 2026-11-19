<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Kos</title>
</head>
<body style="font-family: Arial, sans-serif; display: flex; justify-content: center; margin-top: 50px;">
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 8px; width: 350px;">
        <h2 style="text-align: center;">Daftar Akun Baru</h2>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label><b>Nama Lengkap</b></label><br>
                <input type="text" name="name" style="width: 100%; padding: 8px;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label><b>Email</b></label><br>
                <input type="email" name="email" style="width: 100%; padding: 8px;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label><b>Password</b> (minimal 6 karakter)</label><br>
                <input type="password" name="password" style="width: 100%; padding: 8px;" required minlength="6">
            </div>

            <button type="submit" style="width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Daftar Sekarang</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>
</body>
</html>