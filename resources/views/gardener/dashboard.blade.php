@extends('layouts.gardener')

@section('title', 'Dashboard')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/gardener/dashboard.css') }}">
@endpush


@section('content')

    {{-- Your dashboard content moved here --}}
    <div class="welcome-banner">
        <h2>Welcome back, Alex!</h2>
        <p>You have 3 appointments scheduled for today</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>12</h3>
                <p>Upcoming Jobs</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>5</h3>
                <p>Pending Requests</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3>$1,240</h3>
                <p>Monthly Earnings</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
                <h3>4.8</h3>
                <p>Customer Rating</p>
            </div>
        </div>
    </div>

    <div class="section-title">
        <h2>Today's Schedule</h2>
        <a href="#" class="view-all">View All</a>
    </div>
    <div class="schedule-container">
        <div class="schedule-card">
            <div class="schedule-header">
                <span class="schedule-time">9:00 AM</span>
                <span class="schedule-service">Lawn Care</span>
            </div>
            <h3 class="schedule-client">Sarah M.</h3>
            <p class="schedule-address">
                <i class="fas fa-map-marker-alt"></i>
                123 Green St, Suburbia
            </p>
            <div class="schedule-actions">
                <button class="btn btn-outline details-btn" data-client="Sarah M." data-service="Lawn Care"
                    data-time="9:00 AM" data-address="123 Green St, Suburbia">
                    <i class="fas fa-info-circle"></i> Details
                </button>

                <x-button color="success"><i class="fas fa-directions"></i> Directions</x-button>

            </div>
        </div>
        <div class="schedule-card">
            <div class="schedule-header">
                <span class="schedule-time">1:00 PM</span>
                <span class="schedule-service">Balcony Setup</span>
            </div>
            <h3 class="schedule-client">Mark R.</h3>
            <p class="schedule-address">
                <i class="fas fa-map-marker-alt"></i>
                456 Highrise Ave, Apt 15B
            </p>
            <div class="schedule-actions">
                <button class="btn btn-outline details-btn" data-client="Mark R." data-service="Balcony Setup"
                    data-time="1:00 PM" data-address="456 Highrise Ave, Apt 15B">
                    <i class="fas fa-info-circle"></i> Details
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-directions"></i> Directions
                </button>
            </div>
        </div>
        <div class="schedule-card">
            <div class="schedule-header">
                <span class="schedule-time">4:00 PM</span>
                <span class="schedule-service">Pruning</span>
            </div>
            <h3 class="schedule-client">Jenna K.</h3>
            <p class="schedule-address">
                <i class="fas fa-map-marker-alt"></i>
                789 Old Mill Rd
            </p>
            <div class="schedule-actions">
                <button class="btn btn-outline details-btn" data-client="Jenna K." data-service="Pruning"
                    data-time="4:00 PM" data-address="789 Old Mill Rd">
                    <i class="fas fa-info-circle"></i> Details
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-directions"></i> Directions
                </button>
            </div>
        </div>
    </div>

    <div class="section-title">
        <h2>Booking Requests</h2>
        <a href="#" class="view-all">View All</a>
    </div>
    <div class="requests-container">
        <div class="request-card">
            <div class="request-header">
                <div class="request-info">
                    <h3 class="request-client">David L.</h3>
                    <p class="request-details">
                        <i class="fas fa-calendar-alt"></i>
                        Mon, Oct 26 @ 3:00 PM
                    </p>
                    <p class="request-details">
                        <i class="fas fa-leaf"></i>
                        Full Garden Maintenance
                    </p>
                </div>
                <div class="request-earning">
                    <span class="earning-label">Est. Earning</span>
                    <span class="earning-amount">$85.00</span>
                </div>
            </div>
            <div class="request-actions">
                <button class="btn btn-reject">
                    <i class="fas fa-times"></i> Reject
                </button>
                <button class="btn btn-accept">
                    <i class="fas fa-check"></i> Accept
                </button>
            </div>
        </div>
        <div class="request-card">
            <div class="request-header">
                <div class="request-info">
                    <h3 class="request-client">Emily W.</h3>
                    <p class="request-details">
                        <i class="fas fa-calendar-alt"></i>
                        Tue, Oct 27 @ 10:00 AM
                    </p>
                    <p class="request-details">
                        <i class="fas fa-bug"></i>
                        Pest Control
                    </p>
                </div>
                <div class="request-earning">
                    <span class="earning-label">Est. Earning</span>
                    <span class="earning-amount">$50.00</span>
                </div>
            </div>
            <div class="request-actions">
                <button class="btn btn-reject">
                    <i class="fas fa-times"></i> Reject
                </button>
                <button class="btn btn-accept">
                    <i class="fas fa-check"></i> Accept
                </button>
            </div>
        </div>
    </div>

    <div class="section-title">
        <h2>Quick Actions</h2>
    </div>
    <div class="actions-container">
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <span class="action-title">Set Availability</span>
        </div>
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <span class="action-title">View All Jobs</span>
        </div>
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <span class="action-title">My Profile</span>
        </div>
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <span class="action-title">Earnings Report</span>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>

    <!-- Booking Details Modal -->
    <div class="modal-overlay" id="bookingModal">
        <script>
            // Mobile menu functionality
            document.getElementById('mobileMenuBtn').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                const sidebar = document.getElementById('sidebar');
                const mobileMenuBtn = document.getElementById('mobileMenuBtn');

                if (window.innerWidth <= 768 &&
                    !sidebar.contains(event.target) &&
                    !mobileMenuBtn.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            });

            // Booking request actions
            document.querySelectorAll('.btn-accept').forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.request-card');
                    const clientName = card.querySelector('.request-client').textContent;

                    // Show loading state
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Accepting...';
                    this.disabled = true;

                    // Simulate API call
                    setTimeout(() => {
                        card.style.opacity = '0.7';
                        card.innerHTML = `
                        <div style="text-align: center; padding: 2rem;">
                            <i class="fas fa-check-circle" style="color: var(--success); font-size: 2rem; margin-bottom: 1rem;"></i>
                            <p>Booking accepted for ${clientName}</p>
                        </div>
                    `;
                    }, 1000);
                });
            });

            document.querySelectorAll('.btn-reject').forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.request-card');
                    const clientName = card.querySelector('.request-client').textContent;

                    if (confirm(`Are you sure you want to reject ${clientName}'s booking request?`)) {
                        // Show loading state
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
                        this.disabled = true;

                        // Simulate API call
                        setTimeout(() => {
                            card.style.opacity = '0.7';
                            card.innerHTML = `
                            <div style="text-align: center; padding: 2rem;">
                                <i class="fas fa-times-circle" style="color: var(--danger); font-size: 2rem; margin-bottom: 1rem;"></i>
                                <p>Booking rejected for ${clientName}</p>
                            </div>
                        `;
                        }, 1000);
                    }
                });
            });

            // Schedule card interactions
            document.querySelectorAll('.schedule-card .btn-primary').forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.schedule-card');
                    const address = card.querySelector('.schedule-address').textContent.trim();
                    alert(`Opening directions to: ${address}`);
                });
            });

            // Quick actions functionality
            document.querySelectorAll('.action-card').forEach(card => {
                card.addEventListener('click', function() {
                    const actionName = this.querySelector('.action-title').textContent;
                    alert(`Opening ${actionName}`);
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    document.getElementById('sidebar').classList.remove('active');
                }
            });

            // Booking Details Modal Functionality
            const bookingModal = document.getElementById('bookingModal');
            const modalBackBtn = document.getElementById('modalBackBtn');
            const modalRejectBtn = document.getElementById('modalRejectBtn');
            const modalAcceptBtn = document.getElementById('modalAcceptBtn');
            const modalDirectionsBtn = document.getElementById('modalDirectionsBtn');
            const detailsButtons = document.querySelectorAll('.details-btn');

            // Open modal when details button is clicked
            detailsButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const clientName = this.getAttribute('data-client');
                    const service = this.getAttribute('data-service');
                    const time = this.getAttribute('data-time');
                    const address = this.getAttribute('data-address');

                    // Update modal content
                    document.getElementById('modalClientName').textContent = clientName;
                    document.getElementById('modalService').textContent = service;
                    document.getElementById('modalTime').textContent = time;
                    document.getElementById('modalClientAddress').textContent = address;

                    // Show modal
                    bookingModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            });

            // Close modal when back button is clicked
            modalBackBtn.addEventListener('click', function(e) {
                e.preventDefault();
                bookingModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            });

            // Close modal when clicking outside
            bookingModal.addEventListener('click', function(e) {
                if (e.target === bookingModal) {
                    bookingModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });

            // Modal directions button
            modalDirectionsBtn.addEventListener('click', function() {
                const address = document.getElementById('modalClientAddress').textContent;
                alert(`Opening directions to: ${address}`);
            });

            // Modal accept booking
            modalAcceptBtn.addEventListener('click', function() {
                if (confirm('Are you sure you want to accept this booking?')) {
                    // Show loading state
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Accepting...';
                    this.disabled = true;

                    // Simulate API call
                    setTimeout(() => {
                        alert('Booking accepted successfully!');
                        bookingModal.classList.remove('active');
                        document.body.style.overflow = 'auto';

                        // Reset button
                        this.innerHTML = '<i class="fas fa-check-circle"></i> Accept Booking';
                        this.disabled = false;
                    }, 1500);
                }
            });

            // Modal reject booking
            modalRejectBtn.addEventListener('click', function() {
                if (confirm('Are you sure you want to reject this booking?')) {
                    // Show loading state
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
                    this.disabled = true;

                    // Simulate API call
                    setTimeout(() => {
                        alert('Booking rejected successfully!');
                        bookingModal.classList.remove('active');
                        document.body.style.overflow = 'auto';

                        // Reset button
                        this.innerHTML = '<i class="fas fa-times-circle"></i> Reject Booking';
                        this.disabled = false;
                    }, 1500);
                }
            });

            // Phone number click functionality
            document.querySelector('a[href^="tel:"]').addEventListener('click', function(e) {
                e.preventDefault();
                const phoneNumber = this.getAttribute('href').replace('tel:', '');
                if (confirm(`Call ${phoneNumber}?`)) {
                    alert(`Calling ${phoneNumber}...`);
                }
            });
        </script>
    @endsection
