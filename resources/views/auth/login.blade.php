<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>
    <p>Autism Early Screening Support System</p>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <label>Username</label>
        <input type="text" name="username"
               value="{{ old('username') }}" required>

        <br><br>

        <label>Password</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Login</button>
    </form>
    
    <p> </p>
    <a href="{{ route('password.request') }}">Forgot Password?</a>

    <hr>

    <h3>Don't have an account?</h3>

    <p>Register as:</p>

    <a href="{{ route('register.parent') }}">Parent Registration</a>
    <br><br>

    <a href="{{ route('register.admin') }}">NGO Admin Registration</a>
    <br><br>

</body>
</html>
