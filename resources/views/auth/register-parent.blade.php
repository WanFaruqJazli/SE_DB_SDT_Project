<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Registration</title>
</head>
<body>

    <h1>Parent Registration</h1>
    <p>Create an account to access the Autism Early Screening Support System.</p>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('register.parent.store') }}" method="POST">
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

        <h3>Parent Information</h3>

        <label>Contact Number</label>
        <input type="text" name="contact_no" value="{{ old('contact_no') }}" required>

        <br><br>

        <label>Address Line 1</label>
        <input type="text" name="address_line1" value="{{ old('address_line1') }}" required>

        <br><br>

        <label>Address Line 2</label>
        <input type="text" name="address_line2" value="{{ old('address_line2') }}">

        <br><br>

        <label>City</label>
        <input type="text" name="city" value="{{ old('city') }}" required>

        <br><br>

        <label>Postcode</label>
        <input type="text" name="postcode" value="{{ old('postcode') }}" required>

        <br><br>

        <label>State</label>
        <input type="text" name="state" value="{{ old('state') }}" required>

        <br><br>

        <label>Relationship to Child</label>
        <input type="text" name="relationship_to_child"
               value="{{ old('relationship_to_child') }}" required>

        <br><br>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</body>
</html>
