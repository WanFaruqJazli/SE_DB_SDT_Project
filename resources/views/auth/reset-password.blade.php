<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-auth-page">

    <main class="p001-auth-container">

        <!-- LEFT PANEL: SYSTEM BRANDING -->
        <section class="p001-auth-brand">
            <p class="p001-brand-small">EXCELLENCE SYNERGY RESOURCES</p>

            <h1>AWARE</h1>

            <p>
                Autism Early Screening Support System
            </p>

            <p>
                Secure your account with a new password.
            </p>
        </section>

        <!-- RIGHT PANEL: RESET PASSWORD FORM -->
        <section class="p001-auth-content">

            <div class="p001-login-box">

                <h2>Reset Password</h2>

                <p class="p001-login-subtitle">
                    Enter your new password below.
                </p>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="p001-login-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('password.update') }}"
                      method="POST"
                      class="p001-login-form">

                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- Email Address -->
                    <div class="p001-login-field">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ $email }}"
                            readonly
                            required
                        >
                    </div>

                    <!-- New Password -->
                    <div class="p001-login-field">
                        <label for="password">New Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter new password"
                            required
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div class="p001-login-field">
                        <label for="password_confirmation">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter new password"
                            required
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="p001-login-button">
                        Reset Password
                    </button>

                </form>

                <div class="p001-login-divider">
                    <span>Remember your password?</span>
                </div>

                <p class="p001-register-text">
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>

            </div>

        </section>

    </main>

</body>
</html>