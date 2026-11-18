<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kos</title>
</head>
<body style="font-family: Arial, sans-serif; display: flex; justify-content: center; margin-top: 50px;">
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 8px; width: 350px;">
        <h2 style="text-align: center;">Login Sistem Kos</h2>

        @if(session('success'))
            <div style="color: green; margin-bottom: 10px; text-align: center;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div style="color: red; margin-bottom: 10px; text-align: center;">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label><b>Email</b></label><br>
                <input type="email" name="email" style="width: 100%; padding: 8px;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label><b>Password</b></label><br>
                <input type="password" name="password" style="width: 100%; padding: 8px;" required>
            </div>

            <button type="submit" style="width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Masuk</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>
</body>
</html>