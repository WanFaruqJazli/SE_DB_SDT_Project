<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-auth-page">

    <main class="p001-auth-container">

        <!-- LEFT PANEL: SYSTEM BRANDING -->
        <section class="p001-auth-brand">

            <p class="p001-brand-small">Welcome to</p>

            <h1>
                Autism Wellness,<br>
                Assessment,<br>
                Recognition &<br>
                Early Support<br>
                (AWARE)
            </h1>

        </section>


        <!-- RIGHT PANEL: LOGIN FORM -->
        <section class="p001-auth-content">

            <div class="p001-login-box">

                <h2>Welcome back!</h2>
                <p class="p001-login-subtitle">
                    Login to your account
                </p>

                <!-- Role Selection -->
                <div class="p001-role-tabs">

                    <button
                        type="button"
                        class="p001-role-tab {{ old('role', 'parent') === 'parent' ? 'p001-role-active' : '' }}"
                        data-role="parent"
                        aria-pressed="{{ old('role', 'parent') === 'parent' ? 'true' : 'false' }}">
                        Parent
                    </button>

                    <button
                        type="button"
                        class="p001-role-tab {{ old('role', 'parent') === 'ngo_admin' ? 'p001-role-active' : '' }}"
                        data-role="ngo_admin"
                        aria-pressed="{{ old('role', 'parent') === 'ngo_admin' ? 'true' : 'false' }}">
                        NGO Admin
                    </button>

                </div>


                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="p001-login-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                <!-- Login Form -->
                <form action="{{ route('login.submit') }}"
                      method="POST"
                      class="p001-login-form">

                    @csrf

                    <!-- Selected Role -->
                    <input
                        type="hidden"
                        name="role"
                        id="selected-role"
                        value="{{ old('role', 'parent') }}"
                    >

                    <div class="p001-login-field">
                        <input
                            type="text"
                            name="username"
                            placeholder="Email or Username"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="p001-login-field">
                        <input
                            type="password"
                            name="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="p001-forgot-link">
                        <a href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit" class="p001-login-button">
                        Login
                    </button>

                </form>


                <div class="p001-login-divider">
                    <span>or</span>
                </div>

                <p class="p001-register-text">
                    Don't have an account?
                    <!--<a href="{{ route('register.parent') }}">
                        Register here
                    </a> -->
                </p>

                <div class="p001-register-options">
                    <a href="{{ route('register.parent') }}">
                        Parent Registration
                    </a>

                    <span>|</span>

                    <a href="{{ route('register.admin') }}">
                        NGO Admin Registration
                    </a>
                </div>

            </div>

        </section>

    </main>


    <!-- Role Selection Script -->
    <script>
        const roleTabs = document.querySelectorAll('.p001-role-tab');
        const selectedRole = document.getElementById('selected-role');

        roleTabs.forEach(tab => {
            tab.addEventListener('click', function () {

                roleTabs.forEach(item => {
                    item.classList.remove('p001-role-active');
                    item.setAttribute('aria-pressed', 'false');
                });

                this.classList.add('p001-role-active');
                this.setAttribute('aria-pressed', 'true');

                selectedRole.value = this.dataset.role;
            });
        });
    </script>

</body>
</html>
