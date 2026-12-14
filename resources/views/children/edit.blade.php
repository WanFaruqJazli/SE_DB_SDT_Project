<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Child Profile | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-registration-page">

    <main class="p001-registration-container">

        <!-- PAGE HEADER -->
        <header class="p001-registration-header">

            <a href="{{ route('children.show', $child->child_id) }}"
               class="p001-back-link">
                &larr; Back to Child Profile
            </a>

            <p class="p001-brand-label">AWARE SYSTEM</p>

            <h1>Update Child Profile</h1>

            <p class="p001-registration-subtitle">
                Update the child's personal and medical information.
            </p>

        </header>

        <!-- EDIT FORM -->
        <section class="p001-registration-card">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="p001-registration-error">

                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <form action="{{ route('children.update', $child->child_id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- CHILD INFORMATION -->
                <div class="p001-form-section">

                    <div class="p001-section-heading">
                        <h2>Child Information</h2>
                        <p>Update the child's basic personal information.</p>
                    </div>

                    <div class="p001-form-grid">

                        <!-- Child Name -->
                        <div class="p001-form-group p001-full-width">

                            <label for="c_name">Child Name</label>

                            <input
                                type="text"
                                id="c_name"
                                name="c_name"
                                value="{{ old('c_name', $child->c_name) }}"
                                placeholder="Enter child's full name"
                                required
                            >

                        </div>

                        <!-- Date of Birth -->
                        <div class="p001-form-group">

                            <label for="date_of_birth">Date of Birth</label>

                            <input
                                type="date"
                                id="date_of_birth"
                                name="date_of_birth"
                                value="{{ old('date_of_birth', $child->date_of_birth) }}"
                                required
                            >

                        </div>

                        <!-- IC Number -->
                        <div class="p001-form-group">

                            <label for="ic_num">IC Number (12 digits)</label>

                            <input
                                type="text"
                                id="ic_num"
                                name="ic_num"
                                maxlength="12"
                                value="{{ old('ic_num', $child->ic_num) }}"
                                placeholder="e.g. 120101011234"
                                required
                            >

                        </div>

                        <!-- Gender -->
                        <div class="p001-form-group">

                            <label for="gender">Gender</label>

                            <select id="gender" name="gender" required>

                                <option value="">-- Select Gender --</option>

                                <option value="Male"
                                    {{ old('gender', $child->gender) == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ old('gender', $child->gender) == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- MEDICAL INFORMATION -->
                <div class="p001-form-section">

                    <div class="p001-section-heading">
                        <h2>Medical Information</h2>
                        <p>Update relevant medical history, if available.</p>
                    </div>

                    <div class="p001-form-grid">

                        <div class="p001-form-group p001-full-width">

                            <label for="medical_history">
                                Medical History
                            </label>

                            <textarea
                                id="medical_history"
                                name="medical_history"
                                rows="5"
                                placeholder="Enter relevant medical history (optional)"
                            >{{ old('medical_history', $child->medical_history) }}</textarea>

                        </div>

                    </div>

                </div>

                <!-- ACTION BUTTONS -->
                <button type="submit" class="p001-register-button">
                    Update Profile
                </button>

                <div class="p001-existing-account">
                    <a href="{{ route('children.show', $child->child_id) }}">
                        Cancel and Return to Profile
                    </a>
                </div>

            </form>

        </section>

        <footer class="p001-registration-footer">
            AWARE - Autism Early Screening Support System
        </footer>

    </main>

</body>
</html>