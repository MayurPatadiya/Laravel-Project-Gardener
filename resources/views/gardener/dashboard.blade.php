@extends('layouts.gardener')

@section('title', 'Gardener Dashboard')


@section('content')
    {{-- WELCOME BANNER --}}
    <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-lg-5 mb-4 position-relative overflow-hidden">
        <div class="position-relative z-2">
            <h2 class="fw-bold text-dark mb-1">Welcome back, Gardener! 👋</h2>
            <p class="text-muted mb-0">You have <strong class="text-primary">3 appointments</strong> scheduled for today.</p>
        </div>
        {{-- Decorative Icon --}}
        <i class="fas fa-leaf position-absolute text-success opacity-25"
            style="font-size: 10rem; right: -20px; bottom: -40px;"></i>
    </div>

    {{-- 1. STATS GRID --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mb-4">
        <div class="col">
            <x-stat-card icon="fas fa-calendar-check" value="12" label="Upcoming Jobs" color="primary" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-clock" value="5" label="Pending Requests" color="warning" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-dollar-sign" value="$1,240" label="Monthly Earnings" color="success" />
        </div>
        <div class="col">
            <x-stat-card icon="fas fa-star" value="4.8" label="Rating" color="info" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- 2. TODAY'S SCHEDULE (Left Column) --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">Today's Schedule</h5>
                <a href="#" class="text-decoration-none text-primary fw-medium small">View Calendar</a>
            </div>

            <x-schedule-card time="9:00 AM" service="Lawn Care" client="Sarah Mitchell" address="123 Green St, Suburbia" />
            <x-schedule-card time="1:00 PM" service="Balcony Setup" client="Mark Robinson"
                address="456 Highrise Ave, Apt 15B" />
            <x-schedule-card time="4:00 PM" service="Pruning" client="Jenna K." address="789 Old Mill Rd" />
        </div>

        {{-- 3. BOOKING REQUESTS (Right Column) --}}
        <div class="col-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">New Requests</h5>
                <span class="badge bg-danger rounded-pill">2 New</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <x-request-card client="David Lee" date="Mon, Oct 26 @ 3:00 PM" service="Full Garden Maintenance"
                    price="$85.00" />
                <x-request-card client="Emily White" date="Tue, Oct 27 @ 10:00 AM" service="Pest Control" price="$50.00" />
            </div>
        </div>
    </div>

    {{-- 4. QUICK ACTIONS --}}
    <h5 class="fw-bold mb-3">Quick Actions</h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="col">
            <x-action-card icon="fas fa-calendar-alt" title="Availability" link="{{ route('gardener.schedule') }}" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-briefcase" title="All Jobs" link="{{ route('gardener.jobs') }}" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-user" title="Profile" link="{{ route('gardener.profile') }}" />
        </div>
        <div class="col">
            <x-action-card icon="fas fa-chart-line" title="Reports" />
        </div>
    </div>

    {{-- BOOKING DETAILS MODAL (Reused) --}}
    <div class="modal fade" id="bookingDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold text-primary">Job Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-user fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1" id="modalClientName">Client Name</h4>
                        <p class="text-muted mb-0" id="modalService">Service Type</p>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-clock text-muted me-3" style="width: 20px;"></i>
                            <span class="fw-medium text-dark" id="modalTime">Time</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="fas fa-map-marker-alt text-muted me-3 mt-1" style="width: 20px;"></i>
                            <span class="fw-medium text-dark" id="modalClientAddress">Address</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" id="modalDirectionsBtn"><i class="fas fa-directions me-2"></i>Get
                            Directions</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- MODAL LOGIC ---
            const bookingModal = new bootstrap.Modal(document.getElementById('bookingDetailsModal'));

            document.querySelectorAll('.details-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('modalClientName').textContent = this.dataset.client;
                    document.getElementById('modalService').textContent = this.dataset.service;
                    document.getElementById('modalTime').textContent = this.dataset.time;
                    document.getElementById('modalClientAddress').textContent = this.dataset
                        .address;
                    bookingModal.show();
                });
            });

            document.getElementById('modalDirectionsBtn').addEventListener('click', function() {
                const address = document.getElementById('modalClientAddress').textContent;
                window.open(`https://maps.google.com/?q=${encodeURIComponent(address)}`, '_blank');
            });

            // --- ACCEPT/REJECT LOGIC ---
            document.querySelectorAll('.btn-accept').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.request-card');
                    const name = card.querySelector('.request-client').textContent;

                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    this.disabled = true;

                    setTimeout(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Booking Accepted!',
                            text: `You have accepted the job for ${name}.`,
                            confirmButtonColor: '#2e7d32',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        card.remove(); // Remove from list
                        // Update badge count logic here if real app
                    }, 1000);
                });
            });

            document.querySelectorAll('.btn-reject').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.request-card');
                    const name = card.querySelector('.request-client').textContent;

                    Swal.fire({
                        title: 'Reject Request?',
                        text: `Are you sure you want to reject the job for ${name}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, reject it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            card.style.opacity = '0.5';
                            Swal.fire('Rejected', 'The booking request has been rejected.',
                                'success');
                            setTimeout(() => card.remove(), 500);
                        }
                    });
                });
            });
        });
    </script>
@endpush
