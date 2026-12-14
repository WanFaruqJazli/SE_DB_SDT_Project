<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Admin Registration</title>
</head>
<body>

    <h1>NGO Admin Registration</h1>
    <p>Create an account for NGO administration access.</p>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('register.admin.store') }}" method="POST">
        @csrf

        <h3>Account Information</h3>

        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" required>

        <br><br>

        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <br><br>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <br><br>

        <label>Password</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <h3>NGO Admin Information</h3>

        <label>Admin Position</label>
        <input type="text" name="admin_position" value="{{ old('admin_position') }}" required>

        <br><br>

        <label>Department</label>
        <input type="text" name="department" value="{{ old('department') }}" required>

        <br><br>

        <label>Office Phone</label>
        <input type="text" name="office_phone" value="{{ old('office_phone') }}" required>

        <br><br>

        <button type="submit">Register</button>
    </form>
    
    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</body>
</html>
