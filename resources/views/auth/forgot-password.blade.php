<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | AWARE</title>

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
                Account recovery made simple and secure.
            </p>
        </section>

        <!-- RIGHT PANEL: FORGOT PASSWORD FORM -->
        <section class="p001-auth-content">

            <div class="p001-login-box">

                <h2>Forgot Password?</h2>

                <p class="p001-login-subtitle">
                    Enter your registered email address to receive a password reset link.
                </p>

                <!-- Success Message -->
                @if (session('status'))
                    <div class="p001-login-success">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="p001-login-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('password.email') }}"
                      method="POST"
                      class="p001-login-form">

                    @csrf

                    <!-- Email Address -->
                    <div class="p001-login-field">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your registered email"
                            required
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="p001-login-button">
                        Send Reset Link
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