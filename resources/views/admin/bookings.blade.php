@extends('layouts.admin')

@section('title', 'Bookings Management')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-primary m-0">Bookings</h2>
            <p class="text-muted m-0">Manage appointments and service schedules</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm" onclick="exportData()">
                <i class="fas fa-download me-2"></i> Export
            </button>
        </div>
    </div>

    {{-- FILTERS CONTAINER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">Filters</h5>
                <a href="#" class="text-decoration-none fw-medium text-primary small" onclick="resetFilters()">Clear All</a>
            </div>

            <div class="row g-3">
                {{-- Search --}}
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0" id="searchInput"
                            placeholder="Search email, service, or address...">
                    </div>
                </div>
                {{-- Status Filter --}}
                <div class="col-6 col-lg-2">
                    <select class="form-select bg-light border-0" id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                {{-- Service Filter (Matches controller logic) --}}
                <div class="col-6 col-lg-2">
                    <select class="form-select bg-light border-0" id="serviceFilter">
                        <option value="all">All Services</option>
                        <option value="Gardening">Gardening</option>
                        <option value="Landscaping">Landscaping</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
                {{-- Sort Filter --}}
                <div class="col-lg-4">
                    <select class="form-select bg-light border-0" id="sortFilter">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="price_low">Price: Low to High</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- BOOKINGS TABLE --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold m-0 text-dark">Booking List</h5>
                <p class="text-muted small m-0" id="showingText">Loading...</p>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2" id="totalCount">0 Total</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-4 py-3 fw-bold border-0">Service Info</th>
                        <th class="px-4 py-3 fw-bold border-0">Customer</th>
                        <th class="px-4 py-3 fw-bold border-0">Schedule</th>
                        <th class="px-4 py-3 fw-bold border-0">Price</th>
                        <th class="px-4 py-3 fw-bold border-0">Status</th>
                        <th class="px-4 py-3 fw-bold border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="bookingsTableBody" class="border-top-0">
                    {{-- JS Populated --}}
                </tbody>
            </table>
        </div>

        {{-- Pagination UI (Static for now based on your reference) --}}
        <div class="card-footer bg-white border-0 p-4 d-flex justify-content-between align-items-center">
            <button class="btn btn-light btn-sm text-muted" disabled><i class="fas fa-chevron-left me-1"></i> Previous</button>
            <div class="d-flex gap-1">
                <button class="btn btn-primary btn-sm">1</button>
            </div>
            <button class="btn btn-light btn-sm text-primary" disabled>Next <i class="fas fa-chevron-right ms-1"></i></button>
        </div>
    </div>

    {{-- VIEW DETAILS MODAL --}}
    <div class="modal fade" id="viewBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    {{-- Header Section --}}
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-2 fw-bold shadow-sm"
                            style="width: 70px; height: 70px;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1" id="modalService">Service Name</h4>
                            <p class="text-muted mb-1"><span id="modalId">#ID</span></p>
                        </div>
                        <div class="ms-auto text-end">
                            <span class="badge" id="modalStatusBadge">Status</span>
                            <p class="small text-muted m-0 mt-1">Payment: <span class="fw-bold" id="modalPayment">Method</span></p>
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Customer Details</small>
                                <div class="mt-2">
                                    <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i> <span id="modalEmail">email@example.com</span></p>
                                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2 text-primary"></i> <span id="modalAddress">Address</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Schedule</small>
                                <div class="mt-2">
                                    <p class="mb-1"><i class="fas fa-calendar me-2 text-primary"></i> <span id="modalDate">Date</span></p>
                                    <p class="mb-0"><i class="fas fa-clock me-2 text-primary"></i> <span id="modalTime">Time</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Addons Section --}}
                    <h6 class="fw-bold text-secondary small text-uppercase mb-2">Addons & Extras</h6>
                    <div class="list-group list-group-flush border rounded-3 mb-3" id="modalAddons">
                        {{-- Populated via JS --}}
                    </div>

                    {{-- Total Price --}}
                    <div class="d-flex justify-content-between align-items-center p-3 bg-primary bg-opacity-10 rounded-3">
                        <span class="fw-bold text-primary">Total Amount</span>
                        <span class="fw-bold text-primary fs-5" id="modalPrice">$0.00</span>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light text-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="modalAcceptBtn" style="display:none;">
                        <i class="fas fa-check me-2"></i> Accept Booking
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // --- CONFIGURATION ---
    // Matches Route::prefix('bookings') -> Route::get('/api/bookings')
    const apiBase = '/admin/api/bookings'; 
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // --- INITIALIZATION ---
    $(document).ready(function() {
        loadBookings();

        // Event Listeners
        $('#searchInput').on('input', debounce(filterData, 500));
        $('#statusFilter, #serviceFilter, #sortFilter').on('change', filterData);

        // Modal Init
        window.viewModal = new bootstrap.Modal(document.getElementById('viewBookingModal'));
    });

    // --- HELPER FUNCTIONS ---
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function formatMoney(amount) {
        return '$' + parseFloat(amount).toLocaleString(undefined, {minimumFractionDigits: 2});
    }

    function formatDate(dateString) {
        if(!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function updateCounts(total) {
        $('#totalCount').text(`${total} Total`);
        $('#showingText').text(`Showing ${total} bookings`);
    }

    // --- CORE DATA FUNCTIONS ---
    function loadBookings() {
        $.ajax({
            url: apiBase, 
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    renderTable(response.bookings);
                    updateCounts(response.total);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                Swal.fire('Error!', 'Failed to load bookings.', 'error');
            }
        });
    }

    function filterData() {
        const search = $('#searchInput').val();
        const status = $('#statusFilter').val();
        const service = $('#serviceFilter').val();
        const sort = $('#sortFilter').val();

        $.ajax({
            url: apiBase, 
            method: 'GET',
            data: { 
                search: search, 
                status: status, 
                service: service, 
                sort: sort 
            },
            success: function(response) {
                if(response.success) {
                    renderTable(response.bookings);
                    updateCounts(response.total);
                }
            },
            error: function(xhr) {
                console.error('Error filtering:', xhr);
            }
        });
    }

    function renderTable(data) {
        const tbody = $('#bookingsTableBody');
        tbody.empty();

        if (!data || data.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No bookings found matching your filters.</td></tr>');
            return;
        }

        data.forEach(b => {
            // Status Badge Logic
            let badgeClass = 'bg-secondary bg-opacity-10 text-secondary';
            if (b.status === 'confirmed') badgeClass = 'bg-success-subtle text-success';
            else if (b.status === 'pending') badgeClass = 'bg-warning-subtle text-warning';
            else if (b.status === 'cancelled') badgeClass = 'bg-danger-subtle text-danger';
            
            let statusLabel = b.status.charAt(0).toUpperCase() + b.status.slice(1);

            // Accept Button Logic (Only show if pending)
            let acceptBtn = '';
            if (b.status === 'pending') {
                acceptBtn = `<button class="btn btn-sm btn-light text-success me-1" onclick="acceptBooking(${b.id})" title="Accept"><i class="fas fa-check"></i></button>`;
            }

            tbody.append(`
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded bg-light text-primary d-flex align-items-center justify-content-center fw-bold fs-5 shadow-sm" 
                                 style="width: 40px; height: 40px;"><i class="fas fa-spa"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">${b.service_type}</h6>
                                <small class="text-muted">#${b.id}</small>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="fw-medium text-dark">${b.email}</div>
                        <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>${b.address.substring(0, 15)}...</small>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-dark fw-medium">${formatDate(b.booking_date)}</div>
                        <small class="text-muted">${b.time_slot}</small>
                    </td>
                    <td class="px-4 py-3 fw-bold text-dark">${formatMoney(b.total_price)}</td>
                    <td class="px-4 py-3"><span class="badge rounded-pill ${badgeClass} px-3 py-2">${statusLabel}</span></td>
                    <td class="px-4 py-3 text-end">
                        <button class="btn btn-sm btn-light text-primary me-1" onclick="viewBooking(${b.id})" title="View Details"><i class="fas fa-eye"></i></button>
                        ${acceptBtn}
                        <button class="btn btn-sm btn-light text-danger" onclick="deleteBooking(${b.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `);
        });
    }

    function resetFilters() {
        $('#searchInput').val('');
        $('#statusFilter').val('all');
        $('#serviceFilter').val('all');
        $('#sortFilter').val('newest');
        loadBookings();
    }

    // --- ACTION FUNCTIONS ---

    // 1. View Booking Modal
    function viewBooking(id) {
        $.ajax({
            url: `${apiBase}/${id}`,
            method: 'GET',
            success: function(response) {
                if(!response.success) {
                    Swal.fire('Error', 'Booking not found', 'error');
                    return;
                }
                
                const b = response.booking;
                
                // Fill Basic Info
                $('#modalService').text(b.service_type);
                $('#modalId').text(`Booking ID: #${b.id}`);
                $('#modalEmail').text(b.email);
                $('#modalAddress').text(b.address);
                $('#modalDate').text(formatDate(b.booking_date));
                $('#modalTime').text(b.time_slot);
                $('#modalPrice').text(formatMoney(b.total_price));
                $('#modalPayment').text(b.payment_method);

                // Status Badge
                const statusBadge = $('#modalStatusBadge');
                statusBadge.text(b.status.toUpperCase());
                let badgeClass = b.status === 'confirmed' ? 'bg-success bg-opacity-10 text-success' :
                                 b.status === 'pending' ? 'bg-warning bg-opacity-10 text-warning' : 
                                 'bg-danger bg-opacity-10 text-danger';
                statusBadge.removeClass().addClass(`badge rounded-pill px-3 py-2 ${badgeClass}`);

                // Handle Accept Button in Modal
                const acceptBtn = $('#modalAcceptBtn');
                acceptBtn.off('click').on('click', function() {
                    window.viewModal.hide();
                    acceptBooking(b.id);
                });
                if(b.status === 'pending') acceptBtn.show();
                else acceptBtn.hide();

                // Handle Addons (assuming JSON or Array)
                const addonsDiv = $('#modalAddons');
                addonsDiv.empty();
                let addons = b.addons;
                
                // Parse if it comes as a string from DB
                if (typeof addons === 'string') {
                    try { addons = JSON.parse(addons); } catch(e) { addons = []; }
                }

                if (addons && addons.length > 0) {
                    addons.forEach(addon => {
                        // Assuming addon is a string name, or object {name: 'x', price: 10}
                        let name = typeof addon === 'object' ? addon.name : addon;
                        addonsDiv.append(`
                            <div class="list-group-item p-2 border-0 d-flex align-items-center bg-light mb-1 rounded">
                                <i class="fas fa-check-circle text-success me-2"></i> ${name}
                            </div>
                        `);
                    });
                } else {
                    addonsDiv.append('<p class="text-muted small fst-italic m-0">No addons selected</p>');
                }

                window.viewModal.show();
            },
            error: function() {
                Swal.fire('Error!', 'Failed to load details.', 'error');
            }
        });
    }

    // 2. Accept Booking
    function acceptBooking(id) {
        Swal.fire({
            title: 'Accept Booking?',
            text: "This will mark the booking as confirmed.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2e7d32',
            confirmButtonText: 'Yes, Confirm it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${apiBase}/${id}/accept`,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function(res) {
                        if(res.success) {
                            Swal.fire('Confirmed!', res.message, 'success');
                            loadBookings(); // Refresh table
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Failed to accept booking.', 'error');
                    }
                });
            }
        });
    }

    // 3. Delete Booking
    function deleteBooking(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${apiBase}/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function(res) {
                        if(res.success) {
                            Swal.fire('Deleted!', res.message, 'success');
                            loadBookings(); // Refresh table
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Failed to delete booking.', 'error');
                    }
                });
            }
        });
    }

    function exportData() {
        Swal.fire({
            icon: 'info',
            title: 'Exporting...',
            text: 'The CSV file will download shortly.',
            timer: 1500,
            showConfirmButton: false
        });
        // window.location.href = '/bookings/export'; // Uncomment if export route exists
    }
</script>
@endpush