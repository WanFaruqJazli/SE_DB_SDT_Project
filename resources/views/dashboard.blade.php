<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

    <h1>Autism Early Screening Support System</h1>
    <h2>Dashboard</h2>

    <p>Welcome, {{ Auth::user()->u_name }}!</p>
    <p>Username: {{ Auth::user()->username }}</p>
    <p>Role: {{ Auth::user()->u_role }}</p>
    
    @if (Auth::user()->u_role === 'parent')
        <h3>Parent Dashboard</h3>
        <p>Manage your child profiles and access screening services.</p>

        <h4>Child Profile Management</h4>
        <a href="{{ route('children.index') }}">Manage Child Profiles</a>

    @elseif (Auth::user()->u_role === 'ngo_admin')
        <h3>NGO Administrator Dashboard</h3>
        <p>Welcome to the NGO administration portal.</p>

        <h4>Child Profile Monitoring</h4>
        <a href="{{ route('children.index') }}">View All Child Profiles</a>
    @endif


    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
