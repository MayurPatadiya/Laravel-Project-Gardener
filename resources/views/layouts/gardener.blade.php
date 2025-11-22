<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gardener Dashboard')</title>

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --bs-primary: #2e7d32;
            --bs-primary-rgb: 46, 125, 50;
            --bs-link-color: #2e7d32;
            --bs-link-hover-color: #1b5e20;
            --bs-body-bg: #f8fdf8;
            --bs-body-font-family: 'Poppins', sans-serif;
            --bs-btn-active-bg: #1b5e20;
            /* active state */
            --bs-btn-active-border-color: #1b5e20;
            --bs-btn-focus-shadow-rgb: 46, 125, 50;
            /* greenish focus ring */
        }

        .btn-primary {
            --bs-btn-bg: #2e7d32;
            --bs-btn-border-color: #2e7d32;
            --bs-btn-hover-bg: #1b5e20;
            --bs-btn-hover-border-color: #1b5e20;
            --bs-btn-active-bg: #1b5e20;
            /* active state */
            --bs-btn-active-border-color: #1b5e20;
            --bs-btn-focus-shadow-rgb: 46, 125, 50;
            /* greenish focus ring */
        }

        .btn-outline-primary {
            --bs-btn-border-color: #2e7d32;
            --bs-btn-color: #2e7d32;
            --bs-btn-hover-bg: #2e7d32;
            --bs-btn-hover-border-color: #2e7d32;
            --bs-btn-hover-color: #ffffff;
            --bs-btn-active-bg: #1b5e20;
            --bs-btn-active-border-color: #1b5e20;
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: #1b5e20;
            /* active state */
            --bs-btn-active-border-color: #1b5e20;
            --bs-btn-focus-shadow-rgb: 46, 125, 50;
            /* greenish focus ring */
        }


        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        /* A tiny bit of CSS for that specific "Lift" effect you like */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .nav-link {
            color: #555;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease-in-out;
        }

        .nav-link:hover {
            background-color: rgba(var(--bs-primary-rgb), 0.1);
            color: var(--bs-primary);
        }

        .nav-pills .nav-link.active,
        .nav-pills .show>.nav-link {
            background-color: var(--bs-primary);
            color: white;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #e0e0e0;
            border-radius: 10px;
        }

        @media (min-width: 992px) {
            .offcanvas-lg {
                position: static;
                visibility: visible !important;
                transform: none !important;
                height: 100vh !important;
                overflow: hidden;
                width: 260px !important;
                border-right: 1px solid #dee2e6;
                display: flex;
                flex-direction: column;
                background-color: white;
            }
        }

        .btn-outline-primary {
            --bs-btn-border-color: #2e7d32;
            --bs-btn-color: #2e7d32;
            --bs-btn-hover-bg: #2e7d32;
            --bs-btn-hover-border-color: #2e7d32;
            --bs-btn-hover-color: #ffffff;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="d-flex w-100 h-100">
        <!-- SIDEBAR -->
        <div class="offcanvas-lg offcanvas-start shadow-sm" tabindex="-1" id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel">
            <!-- Header -->
            <div class="d-flex align-items-center p-4 border-bottom flex-shrink-0" style="height: 80px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-leaf text-primary fs-3"></i>
                    <h4 class="mb-0 fw-bold text-primary tracking-tight">GardenPro</h4>
                </div>
                <button type="button" class="btn-close ms-auto d-lg-none" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>

            <!-- Links -->
            <div class="offcanvas-body p-3 sidebar-scroll d-flex flex-column flex-grow-1"
                style="overflow-y: auto; overflow-x: hidden;">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('gardener.dashboard') }}"
                            class="nav-link {{ request()->routeIs('gardener.dashboard') ? 'active' : '' }} d-flex align-items-center p-3">
                            <i class="fas fa-home fa-fw me-3"></i><span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('gardener.schedule') }}"
                            class="nav-link {{ request()->is('schedule*') ? 'active' : '' }} d-flex align-items-center p-3">
                            <i class="fas fa-calendar-alt fa-fw me-3"></i><span>My Schedule</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('gardener.jobs') }}"
                            class="nav-link {{ request()->is('jobs*') ? 'active' : '' }} d-flex align-items-center justify-content-between p-3">
                            <div class="d-flex align-items-center"><i class="fas fa-briefcase fa-fw me-3"></i><span>My
                                    Jobs</span></div>
                            <span class="badge bg-warning text-dark rounded-pill">3</span>
                        </a>
                    </li>

                    <hr class="my-2 text-muted">
                    <li class="nav-item text-muted small fw-bold px-3 mt-2 mb-1">ACCOUNT</li>

                    {{-- NEW PROFILE LINK ADDED HERE --}}
                    <li class="nav-item">
                        <a href="{{ route('gardener.profile') }}"
                            class="nav-link {{ request()->routeIs('gardener.profile') ? 'active' : '' }} d-flex align-items-center p-3">
                            <i class="fas fa-user-circle fa-fw me-3"></i><span>My Profile</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('gardener.settings') }}"
                            class="nav-link {{ request()->is('settings*') ? 'active' : '' }} d-flex align-items-center p-3">
                            <i class="fas fa-cog fa-fw me-3"></i><span>Settings</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="nav-link w-100 text-start d-flex align-items-center p-3 border-0 bg-transparent text-danger">
                                <i class="fas fa-sign-out-alt fa-fw me-3"></i><span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Footer -->
            <div class="p-3 border-top mt-auto flex-shrink-0 bg-white">
                <div class="d-flex align-items-center gap-3 p-2 rounded hover-bg-light cursor-pointer">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                        style="width:40px; height:40px; font-weight:600;">
                        {{ substr(Auth::user()->name ?? 'AJ', 0, 2) }}
                    </div>
                    <div class="lh-1 overflow-hidden">
                        <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name ?? 'Alex Johnson' }}</div>
                        <div class="d-flex align-items-center gap-1 mt-1">
                            <span class="badge bg-success rounded-pill"
                                style="width: 8px; height: 8px; padding: 0;"></span>
                            <small class="text-muted" style="font-size: 0.75rem;">Available</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="d-flex flex-column flex-grow-1 w-100 h-100" style="overflow: hidden;">
            <!-- Mobile Header -->
            <nav class="navbar bg-white border-bottom shadow-sm d-lg-none px-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn border-0 text-primary p-1" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#sidebarMenu">
                            <i class="fas fa-bars fa-lg"></i>
                        </button>
                        <span class="fw-bold text-primary h5 m-0">GardenPro</span>
                    </div>
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width:32px; height:32px; font-size:0.8rem;">
                        {{ substr(Auth::user()->name ?? 'AJ', 0, 2) }}
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="flex-grow-1 overflow-y-auto p-3 p-lg-4 bg-light">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
