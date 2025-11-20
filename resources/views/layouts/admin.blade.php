<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GardenPro')</title>

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Font (Poppins) --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* --- 1. GLOBAL THEME CONFIG --- */
        :root {
            --bs-primary: #2e7d32;
            /* Your Brand Green */
            --bs-primary-rgb: 46, 125, 50;
            /* RGB for opacity helpers */
            --bs-link-color: #2e7d32;
            --bs-link-hover-color: #1b5e20;
            --bs-body-bg: #f8fdf8;
            --bs-body-font-family: 'Poppins', sans-serif;
        }

        /* Force "Active" buttons to be Green */
        .btn-primary {
            --bs-btn-bg: #2e7d32;
            --bs-btn-border-color: #2e7d32;
            --bs-btn-hover-bg: #1b5e20;
            --bs-btn-hover-border-color: #1b5e20;
            --bs-btn-active-bg: #1b5e20;
        }

        /* --- 2. LAYOUT LOCK (The "Fixed" Behavior) --- */
        html,
        body {
            height: 100%;
            /* Force height to viewport size */
            overflow: hidden;
            /* Kill the main window scrollbar */
        }

        /* --- 3. SIDEBAR STYLING --- */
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

        /* Active State for Sidebar Links */
        .nav-pills .nav-link.active,
        .nav-pills .show>.nav-link {
            background-color: var(--bs-primary);
            color: white;
        }

        /* Custom Scrollbar for Sidebar Links */
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #e0e0e0;
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        /* --- 4. ROBUST DESKTOP SIDEBAR LOGIC --- */
        @media (min-width: 992px) {
            .offcanvas-lg {
                position: static;
                visibility: visible !important;
                transform: none !important;

                /* CRITICAL: Force sidebar to match screen height exactly */
                height: 100vh !important;

                /* Prevent the container itself from scrolling */
                overflow: hidden;

                width: 260px !important;
                border-right: 1px solid #dee2e6;
                display: flex;
                flex-direction: column;
                background-color: white;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- 
      MAIN WRAPPER 
      - w-100 h-100: Fills the screen exactly.
      - d-flex: Puts Sidebar (Left) and Content (Right) side-by-side.
    --}}
    <div class="d-flex w-100 h-100">

        <!-- =======================
             SIDEBAR COMPONENT
        ======================== -->
        <div class="offcanvas-lg offcanvas-start shadow-sm" tabindex="-1" id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel">

            <!-- A. HEADER (Fixed) -->
            <div class="d-flex align-items-center p-4 border-bottom flex-shrink-0" style="height: 80px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-leaf text-primary fs-3"></i>
                    <h4 class="mb-0 fw-bold text-primary tracking-tight">GardenPro</h4>
                </div>
                <!-- Mobile Close Button -->
                <button type="button" class="btn-close ms-auto d-lg-none" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>

            <!-- B. LINKS (Scrollable Area)
                 - flex-grow-1: Takes up all remaining space.
                 - overflow-y-auto: Adds scrollbar ONLY if links don't fit.
                 - overflow-x-hidden: Prevents horizontal scrollbar.
            -->
            <div class="offcanvas-body p-3 sidebar-scroll d-flex flex-column flex-grow-1"
                style="overflow-y: auto; overflow-x: hidden;">

                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link active d-flex align-items-center p-3">
                            <i class="fas fa-home fa-fw me-3"></i><span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.customers') }}" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-users fa-fw me-3"></i><span>Customers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.gardeners') }}"
                            class="nav-link d-flex align-items-center justify-content-between p-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-shield fa-fw me-3"></i><span>Gardeners</span>
                            </div>
                            <span class="badge bg-danger rounded-pill">12</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.services') }}" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-concierge-bell fa-fw me-3"></i><span>Services & Add-ons</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-tags fa-fw me-3"></i><span>Pricing</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-calendar-check fa-fw me-3"></i><span>Bookings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-money-bill-wave fa-fw me-3"></i><span>Transactions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-ticket-alt fa-fw me-3"></i><span>Coupons</span>
                        </a>
                    </li>

                    {{-- Extra Links to test scrolling --}}
                    <hr class="my-2 text-muted">
                    <li class="nav-item text-muted small fw-bold px-3 mt-2 mb-1">SETTINGS</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-cog fa-fw me-3"></i><span>System Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-user-cog fa-fw me-3"></i><span>Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center p-3">
                            <i class="fas fa-question-circle fa-fw me-3"></i><span>Help Center</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- C. FOOTER (Fixed) -->
            <div class="p-3 border-top mt-auto flex-shrink-0 bg-white">
                <div class="d-flex align-items-center gap-3 p-2 rounded hover-bg-light cursor-pointer">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                        style="width:40px; height:40px; font-weight:600;">AD</div>
                    <div class="lh-1">
                        <div class="fw-bold text-dark">Admin User</div>
                        <small class="text-muted" style="font-size: 0.8rem;">admin@gardenpro.com</small>
                    </div>
                    <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                </div>
            </div>
        </div>

        <!-- =======================
             MAIN CONTENT AREA
             - overflow-hidden on wrapper: Keeps layout strict.
        ======================== -->
        <div class="d-flex flex-column flex-grow-1 w-100 h-100" style="overflow: hidden;">

            <!-- Mobile Header Toggle (Visible < 992px) -->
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
                        style="width:32px; height:32px; font-size:0.8rem;">AD</div>
                </div>
            </nav>

            <!-- Actual Page Content (Scrolls Independently) -->
            <main class="flex-grow-1 overflow-y-auto p-3 p-lg-4 bg-light">
                @yield('content')
            </main>
        </div>

    </div>

    {{-- Scripts --}}
    {{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')
</body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')
</body>

</html>
