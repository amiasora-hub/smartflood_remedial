<!DOCTYPE html>
<html>
<head>
    <title>Login SmartFlood</title>
</head>
<body>
    <h2>Login</h2>

    @if($errors->any())
        <p style="color:red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email:</label>
        <input type="email" name="email"><br>

        <label>Password:</label>
        <input type="password" name="password"><br>

        <button type="submit">Login</button>
    </form>

    <p><a href="{{ route('register') }}">Daftar akun baru</a></p>
</body>
</html>
