<!DOCTYPE html>
<html>
<head>
    <title>Edit Child Profile</title>
</head>
<body>
    <h1>Update Child Profile</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('children.update', $child->child_id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Child Name:</label><br>
        <input type="text" name="c_name"
               value="{{ old('c_name', $child->c_name) }}" required>
        <br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $child->date_of_birth) }}" required>
        <br><br>

        <label>IC Number (12 digits):</label><br>
        <input type="text" name="ic_num" maxlength="12"
               value="{{ old('ic_num', $child->ic_num) }}" required>
        <br><br>

        <label>Gender:</label><br>
        <select name="gender" required>
            <option value="">-- Select Gender --</option>
            <option value="Male" {{ old('gender', $child->gender) == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $child->gender) == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        <br><br>

        <label>Medical History:</label><br>
        <textarea name="medical_history">{{ old('medical_history', $child->medical_history) }}</textarea>
        <br><br>

        <button type="submit">Update Profile</button>
    </form>

    <br>
    <a href="{{ route('children.show', $child->child_id) }}">Cancel</a>
</body>
</html>
