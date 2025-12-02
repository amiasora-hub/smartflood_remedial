<!DOCTYPE html>
<html>
<head>
    <title>Register SmartFlood</title>
</head>
<body>
    <h2>Register</h2>

    @if($errors->any())
        <p style="color:red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama:</label>
        <input type="text" name="name"><br>

        <label>Email:</label>
        <input type="email" name="email"><br>

        <label>Password:</label>
        <input type="password" name="password"><br>

        <button type="submit">Daftar</button>
    </form>

    <p><a href="{{ route('login') }}">Sudah punya akun?</a></p>
</body>
</html>
