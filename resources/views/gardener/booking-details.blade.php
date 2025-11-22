@extends('layouts.gardener')

@section('title', 'Booking Details')

@section('content')
    {{-- Header with Back Button --}}
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm rounded-circle shadow-sm text-muted"
            style="width: 40px; height: 40px; display: grid; place-items: center;">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-primary m-0">Booking Request Details</h2>
            <p class="text-muted m-0">View job specifications and client info</p>
        </div>
    </div>

    <div class="row g-4 pb-5 mb-5">
        {{-- LEFT COLUMN: Client & Service Info --}}
        <div class="col-lg-8">

            {{-- Client Info Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark m-0"><i class="fas fa-user-circle text-primary me-2"></i>Client Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-3"
                            style="width: 60px; height: 60px;">
                            JD
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-0">John Doe</h4>
                            <a href="tel:+11234567890" class="text-decoration-none text-primary fw-medium"><i
                                    class="fas fa-phone me-1"></i> +1 123-456-7890</a>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <small class="text-muted d-block mb-1">Service Address</small>
                            <span class="fw-medium text-dark"><i class="fas fa-map-marker-alt text-danger me-2"></i>123 Main
                                St, Anytown, USA</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="openMap()">
                            <i class="fas fa-directions me-1"></i> Directions
                        </button>
                    </div>
                </div>
            </div>

            {{-- Service Details Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark m-0"><i class="fas fa-leaf text-success me-2"></i>Service Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Service Type</small>
                            <p class="fw-bold text-dark fs-5 mb-0">Full Garden Maintenance</p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Requested
                                Date</small>
                            <p class="fw-medium text-dark fs-5 mb-0"><i
                                    class="fas fa-calendar-day text-primary me-2"></i>Mon, Oct 26</p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Time Slot</small>
                            <p class="fw-medium text-dark fs-5 mb-0"><i class="fas fa-clock text-warning me-2"></i>10:00 AM
                                - 12:00 PM</p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Add-ons</small>
                            <p class="fw-medium text-dark mb-0"><span
                                    class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">Premium
                                    Fertilizer</span></p>
                        </div>
                    </div>

                    <div class="alert alert-light border-warning border-start border-start-4 rounded-3">
                        <div class="d-flex gap-2">
                            <i class="fas fa-quote-left text-warning fs-4 opacity-50"></i>
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Client Notes</small>
                                <p class="mb-0 fst-italic text-dark">"Please focus on pruning the roses near the front
                                    walkway. Also, check for aphids."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Earnings & Actions --}}
        <div class="col-lg-4">

            {{-- Earnings Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary text-white overflow-hidden position-relative">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-wallet fa-5x"></i>
                </div>
                <div class="card-body p-4 position-relative z-2">
                    <h6 class="text-white-50 text-uppercase fw-bold mb-3">Estimated Earnings</h6>

                    <div class="d-flex justify-content-between mb-2 border-bottom border-white border-opacity-25 pb-2">
                        <span>Base Service</span>
                        <span class="fw-bold">$85.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Add-ons</span>
                        <span class="fw-bold">$15.00</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-end">
                        <span class="fs-5">Total</span>
                        <span class="display-6 fw-bold">$100.00</span>
                    </div>
                </div>
            </div>

            {{-- Sticky Actions Panel (Mobile Friendly) --}}
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px; z-index: 5;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3">Take Action</h6>
                    <div class="d-grid gap-3">
                        <button class="btn btn-success btn-lg shadow-sm" onclick="acceptBooking()">
                            <i class="fas fa-check-circle me-2"></i> Accept Booking
                        </button>
                        <button class="btn btn-light text-danger btn-lg border" onclick="rejectBooking()">
                            <i class="fas fa-times-circle me-2"></i> Reject Request
                        </button>
                    </div>
                    <p class="text-center text-muted small mt-3 mb-0">
                        <i class="fas fa-info-circle me-1"></i> Accepting will add this job to your schedule.
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openMap() {
            const address = "123 Main St, Anytown, USA";
            window.open(`https://maps.google.com/?q=${encodeURIComponent(address)}`, '_blank');
        }

        function acceptBooking() {
            Swal.fire({
                title: 'Accept Job?',
                text: "This will be added to your schedule.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2e7d32', // Primary Green
                confirmButtonText: 'Yes, Accept it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Accepted!',
                        text: 'Booking has been confirmed successfully.',
                        confirmButtonColor: '#2e7d32'
                    }).then(() => {
                        // Redirect logic would go here
                        // window.location.href = '/jobs'; 
                    });
                }
            });
        }

        function rejectBooking() {
            Swal.fire({
                title: 'Reject Request?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, reject it'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Rejected!',
                        'The booking request has been rejected.',
                        'success'
                    );
                }
            });
        }
    </script>
@endpush
