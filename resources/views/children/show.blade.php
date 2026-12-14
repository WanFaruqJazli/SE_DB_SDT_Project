<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Child Profile Details | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-registration-page">

    <main class="p001-registration-container">

        <!-- PAGE HEADER -->
        <header class="p001-registration-header">

            <a href="{{ route('children.index') }}" class="p001-back-link">
                &larr; Back to Child Profiles
            </a>

            <p class="p001-brand-label">AWARE SYSTEM</p>

            <h1>Child Profile Details</h1>

            <p class="p001-registration-subtitle">
                View the child's personal and medical information.
            </p>

        </header>

        <!-- CHILD PROFILE DETAILS -->
        <section class="p001-registration-card">

            <!-- Success Message -->
            @if (session('status'))
                <div class="p001-child-success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- CHILD INFORMATION -->
            <div class="p001-form-section">

                <div class="p001-section-heading">
                    <h2>Child Information</h2>
                    <p>Personal information of the registered child.</p>
                </div>

                <div class="p001-form-grid">

                    <div class="p001-form-group">
                        <label>Child Name</label>
                        <p>{{ $child->c_name }}</p>
                    </div>

                    <div class="p001-form-group">
                        <label>Date of Birth</label>
                        <p>{{ $child->date_of_birth }}</p>
                    </div>

                    <div class="p001-form-group">
                        <label>IC Number</label>
                        <p>{{ $child->ic_num }}</p>
                    </div>

                    <div class="p001-form-group">
                        <label>Gender</label>
                        <p>{{ $child->gender }}</p>
                    </div>

                </div>

            </div>

            <!-- MEDICAL INFORMATION -->
            <div class="p001-form-section">

                <div class="p001-section-heading">
                    <h2>Medical Information</h2>
                    <p>Medical history provided for the child.</p>
                </div>

                <div class="p001-form-grid">

                    <div class="p001-form-group p001-full-width">
                        <label>Medical History</label>

                        <p>
                            {{ $child->medical_history ?? 'Not provided' }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- ACTION BUTTONS -->
            @if (Auth::user()->u_role === 'parent')

                <a href="{{ route('children.edit', $child->child_id) }}"
                   class="p001-register-button"
                   style="display: block; text-align: center; text-decoration: none;">
                    Edit Profile
                </a>

            @endif

            <div class="p001-existing-account">
                <a href="{{ route('children.index') }}">
                    Back to Child Profiles
                </a>
            </div>

        </section>

        <footer class="p001-registration-footer">
            AWARE - Autism Early Screening Support System
        </footer>

    </main>

</body>
</html>