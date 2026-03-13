<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
        <br><br>
        <input name="password" type="password" placeholder="Password" required>
        <br><br>
        <button type="submit">Login</button>
    </form>

    <p>No account yet? <a href="/register">Register</a></p>
</body>
</html>