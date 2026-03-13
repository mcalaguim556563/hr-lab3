<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <input name="name" placeholder="Name" value="{{ old('name') }}" required>
        <br><br>
        <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
        <br><br>
        <input name="password" type="password" placeholder="Password" required>
        <br><br>
        <input name="password_confirmation" type="password" placeholder="Confirm Password" required>
        <br><br>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="/login">Login</a></p>
</body>
</html>