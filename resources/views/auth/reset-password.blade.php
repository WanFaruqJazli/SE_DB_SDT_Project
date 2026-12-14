<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>

    <h1>Reset Password</h1>

    <p>Enter your new password below.</p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ $email }}" required readonly>

        <br><br>

        <label>New Password</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation" required>

        <br><br>

        <button type="submit">Reset Password</button>
    </form>

</body>
</html>
