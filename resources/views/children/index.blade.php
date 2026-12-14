
<!DOCTYPE html>
<html>
<head>
    <title>Child Profiles</title>
</head>
<body>
    @if (Auth::user()->u_role === 'ngo_admin')
        <h1>All Child Profiles</h1>
        <p>View and monitor all registered child profiles.</p>
    @else
        <h1>My Child Profiles</h1>
        <p>Manage your registered child profiles.</p>

        <a href="{{ route('children.create') }}">Register New Child</a>
    @endif

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @forelse ($children as $child)
        <hr>
        <h3>{{ $child->c_name }}</h3>
        <p>Date of Birth: {{ $child->date_of_birth }}</p>
        <p>IC Number: {{ $child->ic_num }}</p>
        <p>Gender: {{ $child->gender }}</p>

        <a href="{{ route('children.show', $child->child_id) }}">View</a>

        @if (Auth::user()->u_role === 'parent')
            |
            <a href="{{ route('children.edit', $child->child_id) }}">Edit</a>
        @endif

    @empty
        <p>No child profiles registered yet.</p>
    @endforelse

    <br>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>
</body>
</html>
