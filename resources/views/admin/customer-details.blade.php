@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/admin/customers') }}" class="btn btn-light btn-sm rounded-circle shadow-sm text-muted">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="fw-bold text-primary m-0">Customer Details</h2>
            </div>
            <p class="text-muted m-0 ms-5">View and manage customer profile</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm" onclick="fireEditModal()">
                <i class="fas fa-edit me-2"></i> Edit Profile
            </button>
            <button class="btn btn-danger shadow-sm" onclick="fireDeactivate()">
                <i class="fas fa-ban me-2"></i> Deactivate
            </button>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT COLUMN: Profile & Info --}}
        <div class="col-xl-4">

            {{-- Profile Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 text-center p-4">
                <div class="mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow fw-bold fs-1"
                    style="width: 100px; height: 100px;">SM</div>

                <h4 class="fw-bold text-dark mb-1">Sarah Mitchell</h4>
                <p class="text-muted mb-2">sarah.mitchell@example.com</p>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 mb-4">Active Customer</span>

                {{-- Stats Row --}}
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="bg-light p-3 rounded-3 border">
                            <h5 class="fw-bold text-dark m-0">15</h5>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Bookings</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light p-3 rounded-3 border">
                            <h5 class="fw-bold text-success m-0">$1,240</h5>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Spent</small>
                        </div>
                    </div>
                </div>

                {{-- Contact Actions --}}
                <div class="d-grid gap-2">
                    <button class="btn btn-primary shadow-sm" onclick="fireMessage()">
                        <i class="fas fa-envelope me-2"></i> Send Message
                    </button>
                    <a href="tel:+11234567890" class="btn btn-outline-secondary bg-white">
                        <i class="fas fa-phone me-2"></i> Call Customer
                    </a>
                </div>
            </div>

            {{-- Personal Info --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary m-0">Personal Information</h6>
                </div>
                <div class="card-body px-4 pb-4 pt-2">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 py-3 d-flex justify-content-between border-light">
                            <span class="text-muted small">Phone</span>
                            <span class="fw-medium text-dark">+1 (123) 456-7890</span>
                        </li>
                        <li class="list-group-item px-0 py-3 d-flex justify-content-between border-light">
                            <span class="text-muted small">Member Since</span>
                            <span class="fw-medium text-dark">Jan 15, 2023</span>
                        </li>
                        <li class="list-group-item px-0 py-3 d-flex justify-content-between border-light">
                            <span class="text-muted small">Last Login</span>
                            <span class="fw-medium text-dark">Oct 26, 2023</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Address Info --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary m-0">Primary Address</h6>
                </div>
                <div class="card-body px-4 pb-4 pt-2">
                    <p class="fw-medium text-dark mb-1">123 Green Street, Apt 4B</p>
                    <p class="text-muted mb-0">Springfield, IL 62704</p>
                    <div class="mt-3">
                        <span class="badge bg-light text-secondary border">Apartment</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Activity & Bookings --}}
        <div class="col-xl-8">

            {{-- Recent Activity --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark m-0">Recent Activity</h5>
                    <a href="#" class="text-decoration-none fw-medium text-primary small">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        {{-- Item 1 --}}
                        <div class="list-group-item px-4 py-3 border-light d-flex gap-3 align-items-start">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 40px; height: 40px;">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-dark fw-medium">Booking #12345 Completed</p>
                                <small class="text-muted">Lawn Care Service • 2 hours ago</small>
                            </div>
                        </div>

                        {{-- Item 2 --}}
                        <div class="list-group-item px-4 py-3 border-light d-flex gap-3 align-items-start">
                            <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 40px; height: 40px;">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-dark fw-medium">Left a 5-star Rating</p>
                                <small class="text-muted">For Gardener John D. • 1 day ago</small>
                            </div>
                        </div>

                        {{-- Item 3 --}}
                        <div class="list-group-item px-4 py-3 border-light d-flex gap-3 align-items-start">
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 40px; height: 40px;">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-dark fw-medium">Booking #12340 Rescheduled</p>
                                <small class="text-muted">Changed from Oct 20 to Oct 22 • 3 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Booking History --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark m-0">Recent Bookings</h5>
                    <a href="#" class="text-decoration-none fw-medium text-primary small">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="px-4 py-3 border-0">Service</th>
                                <th class="px-4 py-3 border-0">Date & Time</th>
                                <th class="px-4 py-3 border-0">Gardener</th>
                                <th class="px-4 py-3 border-0 text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <tr>
                                <td class="px-4 py-3 fw-medium text-dark">Full Garden Maintenance</td>
                                <td class="px-4 py-3 text-muted small">
                                    <div><i class="fas fa-calendar me-1"></i> Oct 26, 2023</div>
                                    <div class="mt-1"><i class="fas fa-clock me-1"></i> 9:00 AM</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center fw-bold small"
                                            style="width: 28px; height: 28px;">JD</div>
                                        <span class="small fw-medium">John D.</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Completed</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 fw-medium text-dark">Pest Control Treatment</td>
                                <td class="px-4 py-3 text-muted small">
                                    <div><i class="fas fa-calendar me-1"></i> Nov 02, 2023</div>
                                    <div class="mt-1"><i class="fas fa-clock me-1"></i> 2:00 PM</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center fw-bold small"
                                            style="width: 28px; height: 28px;">MS</div>
                                        <span class="small fw-medium">Maria S.</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Upcoming</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 fw-medium text-dark">Lawn Mowing & Trimming</td>
                                <td class="px-4 py-3 text-muted small">
                                    <div><i class="fas fa-calendar me-1"></i> Oct 19, 2023</div>
                                    <div class="mt-1"><i class="fas fa-clock me-1"></i> 10:00 AM</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center fw-bold small"
                                            style="width: 28px; height: 28px;">RK</div>
                                        <span class="small fw-medium">Robert K.</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Completed</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function fireMessage() {
            Swal.fire({
                title: 'Message Sarah',
                input: 'textarea',
                inputPlaceholder: 'Type your message here...',
                showCancelButton: true,
                confirmButtonText: 'Send',
                confirmButtonColor: '#2e7d32',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sent!',
                        text: 'Message has been sent.',
                        confirmButtonColor: '#2e7d32'
                    });
                }
            });
        }

        function fireEditModal() {
            Swal.fire({
                title: 'Edit Customer',
                html: `
                <input id="swal-name" class="swal2-input" placeholder="Full Name" value="Sarah Mitchell">
                <input id="swal-email" class="swal2-input" placeholder="Email" value="sarah.mitchell@example.com">
                <input id="swal-phone" class="swal2-input" placeholder="Phone" value="+1 (123) 456-7890">
            `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Save Changes',
                confirmButtonColor: '#2e7d32',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Profile updated successfully.',
                        confirmButtonColor: '#2e7d32'
                    });
                }
            });
        }

        function fireDeactivate() {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will disable the customer's account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, deactivate!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deactivated!',
                        text: 'Customer account has been deactivated.',
                        icon: 'success',
                        confirmButtonColor: '#2e7d32'
                    });
                }
            })
        }
    </script>
@endpush
