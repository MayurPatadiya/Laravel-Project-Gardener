@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@push('styles')
    <style>
        /* A tiny bit of CSS for that specific "Lift" effect you like */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }
    </style>
@endpush

@section('content')
    {{-- Top Bar (Title & Notifications) --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-success m-0">Dashboard</h2>
            <p class="text-muted m-0">Welcome back, Admin!</p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light position-relative text-secondary rounded-circle p-2 shadow-sm">
                <i class="fas fa-bell fa-lg"></i>
                <span
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                    5
                </span>
            </button>
        </div>
    </div>

    {{-- 1. STATS GRID (Using Component) --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mb-4">
        <div class="col">
            <x-stat-card icon="fas fa-dollar-sign" value="$124,580" label="Total Revenue" color="success" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-calendar-plus" value="24" label="New Bookings" color="primary" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-user-check" value="86" label="Active Gardeners" color="info" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-id-card" value="12" label="Pending KYC" color="warning" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- 2. CHART SECTION --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Revenue Trend</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-success active">Monthly</button>
                        <button type="button" class="btn btn-sm btn-outline-success">Yearly</button>
                    </div>
                </div>
                <div style="height: 300px; position: relative;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        {{-- 3. RECENT ACTIVITY --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Recent Activity</h5>
                    <a href="#" class="text-success text-decoration-none fw-medium small">View All</a>
                </div>

                <div class="d-flex flex-column gap-4">
                    {{-- Activity Item 1 --}}
                    <div class="d-flex gap-3">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:40px; height:40px;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium text-dark" style="font-size: 0.95rem;">New Gardener Registered</p>
                            <small class="text-muted">10 minutes ago</small>
                        </div>
                    </div>

                    {{-- Activity Item 2 --}}
                    <div class="d-flex gap-3">
                        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:40px; height:40px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium text-dark" style="font-size: 0.95rem;">Booking #12345 Completed</p>
                            <small class="text-muted">1 hour ago</small>
                        </div>
                    </div>

                    {{-- Activity Item 3 --}}
                    <div class="d-flex gap-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:40px; height:40px;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium text-dark" style="font-size: 0.95rem;">KYC Required: Sarah M.</p>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                    </div>

                    {{-- Activity Item 4 --}}
                    <div class="d-flex gap-3">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:40px; height:40px;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium text-dark" style="font-size: 0.95rem;">Payment Received: $85.00</p>
                            <small class="text-muted">3 hours ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. QUICK ACTIONS (Using Component) --}}
    <h5 class="fw-bold mb-3">Quick Actions</h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="col">
            <x-action-card icon="fas fa-user-shield" title="Review KYC" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-chart-pie" title="View Reports" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-cog" title="Settings" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-users-cog" title="Manage Users" />
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');

        // We use the CSS variable we defined in Layout for consistency
        const greenColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim();

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [8500, 10200, 9800, 11200, 12500, 13400, 14200, 13800, 15600, 14800, 16200,
                        17500],
                    borderColor: greenColor,
                    backgroundColor: 'rgba(46, 125, 50, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [5, 5],
                            drawBorder: false
                        },
                        ticks: {
                            callback: (val) => '$' + val.toLocaleString()
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Simple click handler for action cards (Demo)
        document.querySelectorAll('.action-hover').forEach(card => {
            card.addEventListener('click', function() {
                // In real app, the <a> tag handles navigation
                // console.log('Card clicked'); 
            });
        });
    </script>
@endpush
