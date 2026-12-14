
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Registration | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-registration-page">

    <div class="p001-registration-container">

        <header class="p001-registration-header">
            <a href="{{ route('login') }}" class="p001-back-link">
                &larr; Back to Login
            </a>

            <p class="p001-brand-label">AWARE SYSTEM</p>

            <h1>Parent Registration</h1>

            <p class="p001-registration-subtitle">
                Create an account to access the Autism Early Screening Support System.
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

            <form action="{{ route('register.parent.store') }}" method="POST">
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
                                value="{{ old('username') }}" placeholder="Enter username" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name') }}" placeholder="Enter full name" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email') }}" placeholder="Enter email address" required>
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
                        <h2>Parent Information</h2>
                        <p>Provide your contact and personal information.</p>
                    </div>

                    <div class="p001-form-grid">

                        <div class="p001-form-group">
                            <label for="contact_no">Contact Number</label>
                            <input type="text" id="contact_no" name="contact_no"
                                value="{{ old('contact_no') }}"
                                placeholder="e.g. 0123456789" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="relationship_to_child">Relationship to Child</label>
                            <input type="text" id="relationship_to_child"
                                name="relationship_to_child"
                                value="{{ old('relationship_to_child') }}"
                                placeholder="e.g. Mother / Father" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="address_line1">Address Line 1</label>
                            <input type="text" id="address_line1" name="address_line1"
                                value="{{ old('address_line1') }}"
                                placeholder="Enter your address" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="address_line2">Address Line 2</label>
                            <input type="text" id="address_line2" name="address_line2"
                                value="{{ old('address_line2') }}"
                                placeholder="Additional address (optional)">
                        </div>

                        <div class="p001-form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city"
                                value="{{ old('city') }}" placeholder="Enter city" required>
                        </div>

                        <div class="p001-form-group">
                            <label for="postcode">Postcode</label>
                            <input type="text" id="postcode" name="postcode"
                                value="{{ old('postcode') }}" placeholder="Enter postcode" required>
                        </div>

                        <div class="p001-form-group p001-full-width">
                            <label for="state">State</label>
                            <input type="text" id="state" name="state"
                                value="{{ old('state') }}" placeholder="Enter state" required>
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
