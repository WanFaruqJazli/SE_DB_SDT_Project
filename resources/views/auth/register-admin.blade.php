<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Admin Registration | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-registration-page">

    <div class="p001-registration-container">

        <header class="p001-registration-header">

            <a href="{{ route('login') }}" class="p001-back-link">
                &larr; Back to Login
            </a>

            <p class="p001-brand-label">AWARE SYSTEM</p>

            <h1>NGO Admin Registration</h1>

            <p class="p001-registration-subtitle">
                Create an account for NGO administration access.
            </p>

        </header>

        <main class="p001-registration-card">

            @if ($errors->any())
                <div class="p001-registration-error">
                    <strong>Please check the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.admin.store') }}" method="POST">
                @csrf

                <section class="p001-form-section">

                    <div class="p001-section-heading">
                        <h2>Account Information</h2>
                        <p>Enter your account details.</p>
                    </div>

                    <div class="p001-form-grid">

                        <div class="p001-form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                value="{{ old('username') }}"
                                placeholder="Enter username" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter full name" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter email address" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password"
                                placeholder="Enter password" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Confirm password" required>
                        </div>

                    </div>

                </section>

                <section class="p001-form-section">

                    <div class="p001-section-heading">
                        <h2>NGO Admin Information</h2>
                        <p>Provide your administrative and department details.</p>
                    </div>

                    <div class="p001-form-grid">

                        <div class="p001-form-group">
                            <label for="admin_position">Admin Position</label>
                            <input type="text" id="admin_position"
                                name="admin_position"
                                value="{{ old('admin_position') }}"
                                placeholder="Enter admin position" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="department">Department</label>
                            <input type="text" id="department"
                                name="department"
                                value="{{ old('department') }}"
                                placeholder="Enter department" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="office_phone">Office Phone</label>
                            <input type="text" id="office_phone"
                                name="office_phone"
                                value="{{ old('office_phone') }}"
                                placeholder="Enter office phone number" required>
                        </div>

                    </div>

                </section>

                <button type="submit" class="p001-register-button">
                    Create Account
                </button>

            </form>

            <p class="p001-existing-account">
                Already have an account?
                <a href="{{ route('login') }}">Login here</a>
            </p>

        </main>

        <footer class="p001-registration-footer">
            AWARE - Autism Early Screening Support System
        </footer>

    </div>

</body>
</html>
