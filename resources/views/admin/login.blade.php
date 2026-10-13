
<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Login</title>
</head>
<body>

    <h1>Super Admin Login</h1>
    <p>Ondo Town Explorer</p>

    @if ($errors->any())
        <p style="color: red;">
            {{ $errors->first() }}
        </p>
    @endif

    <form action="/admin/login" method="POST">
        @csrf

        <div>
            <label>Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <br>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
