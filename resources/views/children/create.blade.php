<!DOCTYPE html>
<html>
<head>
    <title>Register Child Profile</title>
</head>
<body>
    <h1>Register New Child</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('children.store') }}" method="POST">
        @csrf

        <label>Child Name:</label><br>
        <input type="text" name="c_name" value="{{ old('c_name') }}" required>
        <br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
        <br><br>

        <label>IC Number (12 digits):</label><br>
        <input type="text" name="ic_num" maxlength="12" value="{{ old('ic_num') }}" required>
        <br><br>

        <label>Gender:</label><br>
        <select name="gender" required>
            <option value="">-- Select Gender --</option>
            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        <br><br>

        <label>Medical History:</label><br>
        <textarea name="medical_history">{{ old('medical_history') }}</textarea>
        <br><br>

        <button type="submit">Register Child</button>
    </form>

    <br>
    <a href="{{ route('children.index') }}">Back to Child Profiles</a>
</body>
</html>
