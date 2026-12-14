<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
</head>
<body>

    <h1>Forgot Password</h1>

    <p>Enter your registered email address to receive a password reset link.</p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <br><br>

        <button type="submit">Send Reset Link</button>
    </form>

    <p><a href="{{ route('login') }}">Back to Login</a></p>

</body>
</html>
