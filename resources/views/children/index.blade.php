<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Child Profiles | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-child-page">

    <main class="p001-child-container">

        <!-- PAGE HEADER -->
        <header class="p001-child-header">

            <div>
                <p class="p001-brand-label">AWARE SYSTEM</p>

                @if (Auth::user()->u_role === 'ngo_admin')
                    <h1>All Child Profiles</h1>
                    <p class="p001-child-subtitle">
                        View and monitor all registered child profiles.
                    </p>
                @else
                    <h1>My Child Profiles</h1>
                    <p class="p001-child-subtitle">
                        Manage your registered child profiles.
                    </p>
                @endif
            </div>

            <a href="{{ route('dashboard') }}"
               class="p001-child-back">
                Back to Dashboard
            </a>

        </header>

        <!-- SUCCESS MESSAGE -->
        @if (session('status'))
            <div class="p001-child-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- CHILD PROFILE SECTION -->
        <section class="p001-child-section">

            <div class="p001-child-section-header">

                <div>
                    <h2>Registered Children</h2>
                    <p>
                        {{ $children->count() }}
                        {{ $children->count() === 1 ? 'child profile' : 'child profiles' }}
                    </p>
                </div>

                @if (Auth::user()->u_role === 'parent')
                    <a href="{{ route('children.create') }}"
                       class="p001-child-add-button">
                        + Register New Child
                    </a>
                @endif

            </div>

            <!-- CHILD PROFILE LIST -->
            <div class="p001-child-grid">

                @forelse ($children as $child)

                    <article class="p001-child-card">

                        <div class="p001-child-card-top">

                            <div class="p001-child-avatar">
                                {{ strtoupper(substr($child->c_name, 0, 1)) }}
                            </div>

                            <div class="p001-child-name">
                                <h3>{{ $child->c_name }}</h3>
                                <span>Child Profile</span>
                            </div>

                        </div>

                        <div class="p001-child-details">

                            <div class="p001-child-detail-row">
                                <span>Date of Birth</span>
                                <strong>{{ $child->date_of_birth }}</strong>
                            </div>

                            <div class="p001-child-detail-row">
                                <span>IC Number</span>
                                <strong>{{ $child->ic_num }}</strong>
                            </div>

                            <div class="p001-child-detail-row">
                                <span>Gender</span>
                                <strong>{{ $child->gender }}</strong>
                            </div>

                        </div>

                        <div class="p001-child-card-actions">

                            <a href="{{ route('children.show', $child->child_id) }}"
                               class="p001-child-view-button">
                                View Profile
                            </a>

                            @if (Auth::user()->u_role === 'parent')
                                <a href="{{ route('children.edit', $child->child_id) }}"
                                   class="p001-child-edit-button">
                                    Edit
                                </a>
                            @endif

                        </div>

                    </article>

                @empty

                    <div class="p001-child-empty">

                        <div class="p001-child-empty-icon">
                            CP
                        </div>

                        <h3>No Child Profiles Yet</h3>

                        <p>
                            There are currently no child profiles registered.
                        </p>

                        @if (Auth::user()->u_role === 'parent')
                            <a href="{{ route('children.create') }}"
                               class="p001-child-add-button">
                                Register New Child
                            </a>
                        @endif

                    </div>

                @endforelse

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="p001-child-footer">
            AWARE - Autism Early Screening Support System
        </footer>

    </main>

</body>
</html>