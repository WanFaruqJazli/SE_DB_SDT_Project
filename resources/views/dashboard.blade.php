<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AWARE</title>

    <link rel="stylesheet" href="{{ asset('css/p001.css') }}">
</head>

<body class="p001-module p001-dashboard-page">

    <div class="p001-dashboard-layout">

        <!-- Sidebar -->
        <aside class="p001-sidebar">

            <div class="p001-sidebar-brand">
                <h2>AWARE</h2>
                <p>Screening Support System</p>
            </div>

            <div class="p001-sidebar-menu">
                <p class="p001-menu-label">MAIN MENU</p>

                <a href="{{ route('dashboard') }}" class="p001-sidebar-link active">
                    <span>Dashboard</span>
                </a>

                @if (Auth::user()->u_role === 'parent')
                    <a href="{{ route('children.index') }}" class="p001-sidebar-link">
                        <span>Manage Child Profiles</span>
                    </a>

                @elseif (Auth::user()->u_role === 'ngo_admin')
                    <a href="{{ route('children.index') }}" class="p001-sidebar-link">
                        <span>View Child Profiles</span>
                    </a>
                @endif
            </div>

            <div class="p001-sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p001-logout-button">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="p001-dashboard-main">

            <header class="p001-dashboard-topbar">
                <div>
                    <p class="p001-topbar-label">AWARE SYSTEM</p>
                    <h1>Dashboard</h1>
                </div>

                <div class="p001-user-info">
                    <div class="p001-user-avatar">
                        {{ strtoupper(substr(Auth::user()->u_name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ Auth::user()->u_name }}</strong>
                        <p>{{ Auth::user()->u_role === 'parent' ? 'Parent' : 'NGO Administrator' }}</p>
                    </div>
                </div>
            </header>

            <section class="p001-dashboard-content">

                <div class="p001-welcome-card">
                    <div>
                        <p class="p001-welcome-label">WELCOME BACK</p>

                        <h2>Hello, {{ Auth::user()->u_name }}!</h2>

                        @if (Auth::user()->u_role === 'parent')
                            <p>
                                Manage your child profiles and access screening services.
                            </p>
                        @elseif (Auth::user()->u_role === 'ngo_admin')
                            <p>
                                Welcome to the NGO administration portal.
                                Monitor child profiles through the system.
                            </p>
                        @endif
                    </div>
                </div>

                @if (Auth::user()->u_role === 'parent')

                    <section class="p001-dashboard-section">
                        <div class="p001-dashboard-section-heading">
                            <h2>Parent Dashboard</h2>
                            <p>Manage your child's information and profiles.</p>
                        </div>

                        <div class="p001-dashboard-grid">

                            <div class="p001-dashboard-card">
                                <div class="p001-card-icon">01</div>

                                <h3>Child Profile Management</h3>

                                <p>
                                    Create, view and update your child's profile information.
                                </p>

                                <a href="{{ route('children.index') }}"
                                   class="p001-card-link">
                                    Manage Child Profiles &rarr;
                                </a>
                            </div>

                        </div>
                    </section>

                @elseif (Auth::user()->u_role === 'ngo_admin')

                    <section class="p001-dashboard-section">
                        <div class="p001-dashboard-section-heading">
                            <h2>NGO Administrator Dashboard</h2>
                            <p>Access child profile monitoring features.</p>
                        </div>

                        <div class="p001-dashboard-grid">

                            <div class="p001-dashboard-card">
                                <div class="p001-card-icon">01</div>

                                <h3>Child Profile Monitoring</h3>

                                <p>
                                    View and monitor registered child profiles in the system.
                                </p>

                                <a href="{{ route('children.index') }}"
                                   class="p001-card-link">
                                    View All Child Profiles &rarr;
                                </a>
                            </div>

                        </div>
                    </section>

                @endif

            </section>

            <footer class="p001-dashboard-footer">
                AWARE - Autism Early Screening Support System
            </footer>

        </main>

    </div>

</body>
</html>
