<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- External CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Your CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/gardener/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">


    @stack('styles')
</head>

<body>

    <div class="dashboard-container">

        {{-- HEADER --}}
        <header>
            <div class="logo">
                <i class="fas fa-leaf"></i>
                <h1>GardenPro</h1>
            </div>
            <div class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </div>
            <div class="header-actions">
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">AJ</div>
                    <div class="user-info">
                        <h3>Alex Johnson</h3>
                        <div class="status-indicator">
                            <span class="status-dot"></span>
                            <span>Available</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <div class="main-content">

            {{-- SIDEBAR --}}
            <nav class="sidebar" id="sidebar">
                <ul class="nav-menu">

                    <!-- Active link automatically set -->
                    <li class="nav-item">
                        <a href="{{ route('gardener.dashboard') }}"
                            class="nav-link {{ request()->is('Dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home"></i> <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('gardener.schedule') }}"
                            class="nav-link {{ request()->is('schedule') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt"></i> <span>Schedule</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('jobs') }}" class="nav-link {{ request()->is('jobs') ? 'active' : '' }}">
                            <i class="fas fa-briefcase"></i> <span>My Jobs</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('earnings') }}"
                            class="nav-link {{ request()->is('earnings') ? 'active' : '' }}">
                            <i class="fas fa-dollar-sign"></i> <span>Earnings</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('analytics') }}"
                            class="nav-link {{ request()->is('analytics') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i> <span>Analytics</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('settings') }}"
                            class="nav-link {{ request()->is('settings') ? 'active' : '' }}">
                            <i class="fas fa-cog"></i> <span>Settings</span>
                        </a>
                    </li>

                </ul>
            </nav>

            {{-- PAGE CONTENT --}}
            <div class="content">
                <div class="-scroll">

                    {{-- 🔥 PAGE CONTENT LOAD HERE --}}
                    @yield('content')

                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/swal.js') }}"></script>
    @stack('scripts')

</body>

</html>
