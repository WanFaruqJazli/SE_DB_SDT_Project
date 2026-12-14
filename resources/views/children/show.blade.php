<!DOCTYPE html>
<html>
<head>
    <title>Child Profile Details</title>
</head>
<body>
    <h1>Child Profile Details</h1>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <p><strong>Child Name:</strong> {{ $child->c_name }}</p>
    <p><strong>Date of Birth:</strong> {{ $child->date_of_birth }}</p>
    <p><strong>IC Number:</strong> {{ $child->ic_num }}</p>
    <p><strong>Gender:</strong> {{ $child->gender }}</p>
    <p><strong>Medical History:</strong> {{ $child->medical_history ?? 'Not provided' }}</p>

    @if (Auth::user()->u_role === 'parent')
        <a href="{{ route('children.edit', $child->child_id) }}">Edit Profile</a>
        <br><br>
    @endif
    <br><br>

    <a href="{{ route('children.index') }}">Back to Child Profiles</a>
</body>
</html>
