@extends('layouts.admin')

@section('title', 'Customers Management')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-primary m-0">Customers</h2>
            <p class="text-muted m-0">Manage your client base and booking history</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm" onclick="exportData()">
                <i class="fas fa-download me-2"></i> Export
            </button>
            <button class="btn btn-primary shadow-sm" onclick="fireAddCustomerModal()">
                <i class="fas fa-plus me-2"></i> Add Customer
            </button>
        </div>
    </div>

    {{-- FILTERS CONTAINER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">Filters</h5>
                <a href="#" class="text-decoration-none fw-medium text-primary small" onclick="resetFilters()">Clear
                    All</a>
            </div>

            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0" id="searchInput"
                            placeholder="Search customers...">
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select bg-light border-0" id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select bg-light border-0" id="locationFilter">
                        <option value="all">All Locations</option>
                        <option value="Springfield, IL">Springfield</option>
                        <option value="Shelbyville, KY">Shelbyville</option>
                        <option value="Capital City, NY">Capital City</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <select class="form-select bg-light border-0" id="sortFilter">
                        <option value="newest">Sort By: Newest First</option>
                        <option value="oldest">Sort By: Oldest First</option>
                        <option value="spent_high">Total Spent: High to Low</option>
                        <option value="spent_low">Total Spent: Low to High</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- CUSTOMERS TABLE --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold m-0 text-dark">Customer List</h5>
                <p class="text-muted small m-0" id="showingText">Showing all customers</p>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2" id="totalCount">124
                Total</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-4 py-3 fw-bold border-0">Customer</th>
                        <th class="px-4 py-3 fw-bold border-0">Location</th>
                        <th class="px-4 py-3 fw-bold border-0">Bookings</th>
                        <th class="px-4 py-3 fw-bold border-0">Total Spent</th>
                        <th class="px-4 py-3 fw-bold border-0">Status</th>
                        <th class="px-4 py-3 fw-bold border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody" class="border-top-0">
                    {{-- JS Populated --}}
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="card-footer bg-white border-0 p-4 d-flex justify-content-between align-items-center">
            <button class="btn btn-light btn-sm text-muted" disabled><i class="fas fa-chevron-left me-1"></i>
                Previous</button>
            <div class="d-flex gap-1">
                <button class="btn btn-primary btn-sm">1</button>
                <button class="btn btn-light btn-sm">2</button>
                <button class="btn btn-light btn-sm">3</button>
            </div>
            <button class="btn btn-light btn-sm text-primary">Next <i class="fas fa-chevron-right ms-1"></i></button>
        </div>
    </div>

    {{-- VIEW DETAILS MODAL --}}
    <div class="modal fade" id="viewCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary">Customer Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-2 fw-bold shadow-sm"
                            style="width: 80px; height: 80px;" id="modalAvatar">SM</div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1" id="modalName">Sarah Mitchell</h4>
                            <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i><span
                                    id="modalEmail">sarah@example.com</span></p>
                            <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2"></i><span
                                    id="modalLocation">Springfield, IL</span></p>
                        </div>
                        <div class="ms-auto text-end">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 mb-2"
                                id="modalStatus">Active</span>
                            <p class="small text-muted m-0">Member since: <span class="fw-bold">Oct 2023</span></p>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total
                                    Spent</small>
                                <h4 class="fw-bold text-success m-0 mt-1" id="modalSpent">$1,240</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total
                                    Bookings</small>
                                <h4 class="fw-bold text-primary m-0 mt-1" id="modalBookings">15</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Avg.
                                    Rating</small>
                                <h4 class="fw-bold text-warning m-0 mt-1">4.9 <i class="fas fa-star fs-6"></i></h4>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-secondary small text-uppercase mb-3">Recent Activity</h6>
                    <div class="list-group list-group-flush border rounded-3">
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark d-block">Lawn Mowing Service</span>
                                <small class="text-muted">Oct 24, 2023 • Completed</small>
                            </div>
                            <span class="fw-bold text-dark">$85.00</span>
                        </div>
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark">Garden Pruning</span>
                                <small class="text-muted">Sep 12, 2023 • Completed</small>
                            </div>
                            <span class="fw-bold text-dark">$120.00</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light text-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary"><i class="fas fa-envelope me-2"></i> Send
                        Message</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
{{-- <script>
    
    $(document).ready(function() {
        // Initialize
        loadCustomers();
        var link = 'admin/api/customers';

        // Event listeners with jQuery
        $('#searchInput').on('input', filterData);
        $('#statusFilter, #locationFilter, #sortFilter').on('change', filterData);

        // View Modal initialization
        window.viewModal = new bootstrap.Modal(document.getElementById('viewCustomerModal'));
    });

    // --- CORE FUNCTIONS ---
    function loadCustomers() {
        $.ajax({
            url: 'admin/api/customers',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                renderTable(data);
                updateCounts(data);
            },
            error: function(xhr, status, error) {
                console.error('Error loading customers:', error);
                Swal.fire('Error!', 'Failed to load customers', 'error');
            }
        });
    }

    function filterData() {
        const term = $('#searchInput').val().toLowerCase();
        const status = $('#statusFilter').val();
        const location = $('#locationFilter').val();
        
        $.ajax({
            url: link,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let filtered = data.filter(c => {
                    const matchesSearch = c.name.toLowerCase().includes(term) || c.email.toLowerCase().includes(term);
                    const matchesStatus = status === 'all' || c.status === status;
                    const matchesLoc = location === 'all' || c.location === location;
                    return matchesSearch && matchesStatus && matchesLoc;
                });

                const sort = $('#sortFilter').val();
                filtered = sortCustomers(filtered, sort);
                renderTable(filtered);
                updateCounts(filtered);
            },
            error: function(xhr, status, error) {
                console.error('Error filtering customers:', error);
            }
        });
    }

    function sortCustomers(data, sort) {
        switch(sort) {
            case 'newest':
                return data.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
            case 'oldest':
                return data.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
            case 'spent_high':
                return data.sort((a, b) => b.total_spent - a.total_spent);
            case 'spent_low':
                return data.sort((a, b) => a.total_spent - b.total_spent);
            default:
                return data;
        }
    }

    function renderTable(data) {
        const tbody = $('#customersTableBody');
        tbody.empty();

        if (data.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No customers found matching your filters.</td></tr>');
            return;
        }

        data.forEach(c => {
            let badgeClass = c.status === 'active' ? 'bg-success-subtle text-success' :
                            c.status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger';
            let statusLabel = c.status.charAt(0).toUpperCase() + c.status.slice(1);

            tbody.append(`
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-6 shadow-sm" 
                                 style="width: 40px; height: 40px;">${c.avatar || getInitials(c.name)}</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">${c.name}</h6>
                                <small class="text-muted">${c.email}</small>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-muted">${c.location}</td>
                    <td class="px-4 py-3 fw-medium">${c.bookings}</td>
                    <td class="px-4 py-3 fw-bold text-dark">$${parseFloat(c.total_spent).toLocaleString()}</td>
                    <td class="px-4 py-3"><span class="badge rounded-pill ${badgeClass} px-3 py-2">${statusLabel}</span></td>
                    <td class="px-4 py-3 text-end">
                        <button class="btn btn-sm btn-light text-primary me-1" onclick="viewCustomer(${c.id})" title="View Profile"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-light text-secondary me-1" onclick="fireEditCustomer(${c.id})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-light text-danger" onclick="deleteCustomer(${c.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `);
        });
    }

    function getInitials(name) {
        return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
    }

    function updateCounts(data) {
        $('#totalCount').text(`${data.length} Total`);
        $('#showingText').text(`Showing ${data.length} customers`);
    }

    function resetFilters() {
        $('#searchInput').val('');
        $('#statusFilter').val('all');
        $('#locationFilter').val('all');
        $('#sortFilter').val('newest');
        loadCustomers();
    }

    // --- ACTION FUNCTIONS ---

    // 1. Add Customer
    async function fireAddCustomerModal() {
        const { value: formValues } = await Swal.fire({
            title: 'Add New Customer',
            html: `
                <input id="swal-name" class="swal2-input" placeholder="Full Name" required>
                <input id="swal-email" class="swal2-input" placeholder="Email Address" type="email" required>
                <input id="swal-location" class="swal2-input" placeholder="City, State" required>
                <select id="swal-status" class="swal2-input">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Add Customer',
            confirmButtonColor: '#2e7d32',
            preConfirm: () => {
                const name = $('#swal-name').val();
                const email = $('#swal-email').val();
                const location = $('#swal-location').val();
                const status = $('#swal-status').val();
                
                if (!name || !email || !location) {
                    Swal.showValidationMessage('Please fill all required fields');
                    return false;
                }
                return { name, email, location, status };
            }
        });

        if (formValues) {
            // jQuery AJAX call
            $.ajax({
                url: link,
                method: 'POST',
                data: formValues,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire('Success!', data.message, 'success');
                        loadCustomers(); // Reload table without page refresh
                    } else {
                        let errorMessage = 'Something went wrong!';
                        if (data.errors) {
                            errorMessage = Object.values(data.errors).flat().join('<br>');
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                        Swal.fire('Error!', errorMessage, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'Network error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire('Error!', errorMessage, 'error');
                }
            });
        }
    }

    // 2. Edit Customer
    async function fireEditCustomer(id) {
        try {
            // First get customer data
            const customer = await $.ajax({
                url: `${link}${id}`,
                method: 'GET'
            });

            const { value: formValues } = await Swal.fire({
                title: 'Edit Customer',
                html: `
                    <input id="swal-edit-name" class="swal2-input" value="${customer.name}" placeholder="Full Name">
                    <input id="swal-edit-email" class="swal2-input" value="${customer.email}" placeholder="Email Address" type="email">
                    <input id="swal-edit-location" class="swal2-input" value="${customer.location}" placeholder="City, State">
                    <select id="swal-edit-status" class="swal2-input">
                        <option value="active" ${customer.status === 'active' ? 'selected' : ''}>Active</option>
                        <option value="inactive" ${customer.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                        <option value="pending" ${customer.status === 'pending' ? 'selected' : ''}>Pending</option>
                    </select>
                `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Update Customer',
                confirmButtonColor: '#2e7d32',
                preConfirm: () => {
                    const name = $('#swal-edit-name').val();
                    const email = $('#swal-edit-email').val();
                    const location = $('#swal-edit-location').val();
                    const status = $('#swal-edit-status').val();
                    
                    if (!name || !email || !location) {
                        Swal.showValidationMessage('Please fill all required fields');
                        return false;
                    }
                    return { name, email, location, status };
                }
            });

            if (formValues) {
                // jQuery AJAX call for update
                $.ajax({
                    url:`${link}${id}`,
                    method: 'PUT',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.success) {
                            Swal.fire('Success!', data.message, 'success');
                            loadCustomers(); // Reload table without page refresh
                        } else {
                            let errorMessage = 'Something went wrong!';
                            if (data.errors) {
                                errorMessage = Object.values(data.errors).flat().join('<br>');
                            } else if (data.message) {
                                errorMessage = data.message;
                            }
                            Swal.fire('Error!', errorMessage, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        let errorMessage = 'Network error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error!', errorMessage, 'error');
                    }
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error!', 'Failed to load customer data', 'error');
        }
    }

    // 3. Delete Customer
    function deleteCustomer(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // jQuery AJAX call for delete
                $.ajax({
                    url: `/customers/${id}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.success) {
                            Swal.fire('Deleted!', data.message, 'success');
                            loadCustomers(); // Reload table without page refresh
                        } else {
                            Swal.fire('Error!', data.message || 'Failed to delete customer', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Network error occurred', 'error');
                    }
                });
            }
        });
    }

    // 4. View Customer Modal
    function viewCustomer(id) {
        $.ajax({
            url: `${link}${id}`,
            method: 'GET',
            success: function(c) {
                $('#modalName').text(c.name);
                $('#modalAvatar').text(c.avatar || getInitials(c.name));
                $('#modalEmail').text(c.email);
                $('#modalLocation').text(c.location);
                $('#modalSpent').text('$' + parseFloat(c.total_spent).toLocaleString());
                $('#modalBookings').text(c.bookings);

                const statusBadge = $('#modalStatus');
                statusBadge.text(c.status.charAt(0).toUpperCase() + c.status.slice(1));
                
                let badgeClass = c.status === 'active' ? 
                    'badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 mb-2' :
                    c.status === 'pending' ? 
                    'badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 mb-2' :
                    'badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 mb-2';
                
                statusBadge.attr('class', badgeClass);

                window.viewModal.show();
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to load customer details', 'error');
            }
        });
    }

    function exportData() {
        Swal.fire({
            icon: 'info',
            title: 'Exporting...',
            text: 'Your download will start shortly.',
            timer: 1500,
            showConfirmButton: false
        });
    }
</script> --}}
<script>
    // --- GLOBAL CONFIGURATION ---
    // 1. Define the base URL to match your Laravel Routes
    const link = '/admin/api/customers'; 
    
    // 2. Get CSRF Token for security (Required for POST/PUT/DELETE)
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // --- INITIALIZATION ---
    $(document).ready(function() {
        // Load initial data
        loadCustomers();

        // Event Listeners
        $('#searchInput').on('input', debounce(filterData, 500)); // Added debounce for better performance
        $('#statusFilter, #locationFilter, #sortFilter').on('change', filterData);

        // Initialize Bootstrap Modal
        window.viewModal = new bootstrap.Modal(document.getElementById('viewCustomerModal'));
    });

    // --- HELPER FUNCTIONS ---
    // Prevents API spam while typing
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function getInitials(name) {
        if (!name) return 'NA';
        return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
    }

    function updateCounts(data) {
        $('#totalCount').text(`${data.length} Total`);
        $('#showingText').text(`Showing ${data.length} customers`);
    }

    // --- CORE DATA FUNCTIONS ---
    function loadCustomers() {
        $.ajax({
            url: link, 
            method: 'GET',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }, // Forces JSON response
            success: function(response) {
                // Handle both direct array or paginated response formats
                const data = response.customers ? response.customers : response; 
                renderTable(data);
                updateCounts(data);
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                Swal.fire('Error!', 'Failed to load customers.', 'error');
            }
        });
    }

    function filterData() {
        const term = $('#searchInput').val().toLowerCase();
        const status = $('#statusFilter').val();
        const location = $('#locationFilter').val();
        const sort = $('#sortFilter').val();

        $.ajax({
            url: link, 
            method: 'GET',
            data: { 
                search: term, 
                status: status, 
                location: location, 
                sort: sort 
            },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                const data = response.customers ? response.customers : response;
                renderTable(data);
                updateCounts(data);
            },
            error: function(xhr) {
                console.error('Error filtering:', xhr);
            }
        });
    }

    function renderTable(data) {
        const tbody = $('#customersTableBody');
        tbody.empty();

        if (!data || data.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No customers found matching your filters.</td></tr>');
            return;
        }

        data.forEach(c => {
            let badgeClass = c.status === 'active' ? 'bg-success-subtle text-success' :
                             c.status === 'pending' ? 'bg-warning-subtle text-warning' : 
                             'bg-danger-subtle text-danger';
            
            let statusLabel = c.status.charAt(0).toUpperCase() + c.status.slice(1);
            let avatar = c.avatar || getInitials(c.name);
            // Ensure numbers are formatted safely
            let spent = parseFloat(c.total_spent || 0).toLocaleString(undefined, {minimumFractionDigits: 2});

            tbody.append(`
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-6 shadow-sm" 
                                 style="width: 40px; height: 40px;">${avatar}</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">${c.name}</h6>
                                <small class="text-muted">${c.email}</small>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-muted">${c.location || 'N/A'}</td>
                    <td class="px-4 py-3 fw-medium">${c.total_bookings || 0}</td>
                    <td class="px-4 py-3 fw-bold text-dark">$${spent}</td>
                    <td class="px-4 py-3"><span class="badge rounded-pill ${badgeClass} px-3 py-2">${statusLabel}</span></td>
                    <td class="px-4 py-3 text-end">
                        <button class="btn btn-sm btn-light text-primary me-1" onclick="viewCustomer(${c.id})" title="View"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-light text-secondary me-1" onclick="fireEditCustomer(${c.id})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-light text-danger" onclick="deleteCustomer(${c.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `);
        });
    }

    // --- ACTION FUNCTIONS ---

    // 1. Add Customer
    async function fireAddCustomerModal() {
        const { value: formValues } = await Swal.fire({
            title: 'Add New Customer',
            html: `
                <input id="swal-name" class="swal2-input" placeholder="Full Name" required>
                <input id="swal-email" class="swal2-input" placeholder="Email Address" type="email" required>
                <input id="swal-phone" class="swal2-input" placeholder="Phone Number">
                <div class="row">
                    <div class="col-6"><input id="swal-city" class="swal2-input" placeholder="City"></div>
                    <div class="col-6"><input id="swal-state" class="swal2-input" placeholder="State"></div>
                </div>
                <select id="swal-status" class="swal2-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Save',
            confirmButtonColor: '#2e7d32',
            preConfirm: () => {
                const name = $('#swal-name').val();
                const email = $('#swal-email').val();
                if (!name || !email) {
                    Swal.showValidationMessage('Name and Email are required');
                    return false;
                }
                return {
                    name: name,
                    email: email,
                    phone: $('#swal-phone').val(),
                    city: $('#swal-city').val(),
                    state: $('#swal-state').val(),
                    status: $('#swal-status').val()
                };
            }
        });

        if (formValues) {
            $.ajax({
                url: link, 
                method: 'POST',
                data: JSON.stringify(formValues),
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success');
                        filterData(); // Reload data
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to add customer';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    Swal.fire('Error!', msg, 'error');
                }
            });
        }
    }

    // 2. Edit Customer
    async function fireEditCustomer(id) {
        try {
            // Fetch current data first
            const response = await $.ajax({ url: `${link}/${id}`, method: 'GET' });
            const c = response.customer || response; // Handle wrapper if exists

            const { value: formValues } = await Swal.fire({
                title: 'Edit Customer',
                html: `
                    <label class="fw-bold w-100 text-start small text-muted">Name</label>
                    <input id="swal-edit-name" class="swal2-input m-0 mb-2" value="${c.name}">
                    
                    <label class="fw-bold w-100 text-start small text-muted">Email</label>
                    <input id="swal-edit-email" class="swal2-input m-0 mb-2" value="${c.email}">
                    
                    <label class="fw-bold w-100 text-start small text-muted">Location (City)</label>
                    <input id="swal-edit-city" class="swal2-input m-0 mb-2" value="${c.city || ''}" placeholder="City">
                    
                    <label class="fw-bold w-100 text-start small text-muted">Status</label>
                    <select id="swal-edit-status" class="swal2-select m-0 mb-2">
                        <option value="active" ${c.status === 'active' ? 'selected' : ''}>Active</option>
                        <option value="inactive" ${c.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                        <option value="pending" ${c.status === 'pending' ? 'selected' : ''}>Pending</option>
                    </select>
                `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Update',
                confirmButtonColor: '#2e7d32',
                preConfirm: () => {
                    return {
                        name: $('#swal-edit-name').val(),
                        email: $('#swal-edit-email').val(),
                        city: $('#swal-edit-city').val(),
                        status: $('#swal-edit-status').val()
                    };
                }
            });

            if (formValues) {
                $.ajax({
                    url: `${link}/${id}`,
                    method: 'PUT',
                    data: JSON.stringify(formValues),
                    contentType: 'application/json',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function(res) {
                        Swal.fire('Updated!', res.message, 'success');
                        filterData();
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Failed to update customer', 'error');
                    }
                });
            }
        } catch (err) {
            console.error(err);
            Swal.fire('Error!', 'Could not fetch customer data.', 'error');
        }
    }

    // 3. Delete Customer
    function deleteCustomer(id) {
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
                    url: `${link}/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function(res) {
                        Swal.fire('Deleted!', 'Customer has been deleted.', 'success');
                        filterData();
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Failed to delete customer.', 'error');
                    }
                });
            }
        });
    }

    // 4. View Customer Details
    function viewCustomer(id) {
        $.ajax({
            url: `${link}/${id}`,
            method: 'GET',
            success: function(response) {
                const c = response.customer || response;
                
                $('#modalName').text(c.name);
                $('#modalAvatar').text(c.avatar || getInitials(c.name));
                $('#modalEmail').text(c.email);
                $('#modalLocation').text(c.location || 'N/A');
                $('#modalSpent').text('$' + parseFloat(c.total_spent || 0).toLocaleString());
                $('#modalBookings').text(c.total_bookings || 0);
                $('#modalPhone').text(c.phone || 'N/A');
                $('#modalAddress').text(c.address || 'N/A');
                $('#modalCity').text(c.city || 'N/A');
                $('#modalZip').text(c.zip_code || 'N/A');

                const statusBadge = $('#modalStatus');
                statusBadge.text(c.status.charAt(0).toUpperCase() + c.status.slice(1));
                
                let badgeClass = c.status === 'active' ? 'bg-success bg-opacity-10 text-success' :
                                 c.status === 'pending' ? 'bg-warning bg-opacity-10 text-warning' : 
                                 'bg-danger bg-opacity-10 text-danger';
                
                // Reset classes and add new ones (keeping base classes)
                statusBadge.removeClass().addClass(`badge rounded-pill px-3 py-2 mb-2 ${badgeClass}`);

                window.viewModal.show();
            },
            error: function() {
                Swal.fire('Error!', 'Failed to load customer details.', 'error');
            }
        });
    }

    function exportData() {
        Swal.fire({
            icon: 'info',
            title: 'Exporting...',
            text: 'Your download will start shortly.',
            timer: 1500,
            showConfirmButton: false
        });
        // Logic to trigger actual export URL usually goes here
        // window.location.href = `${link}/export`;
    }
</script>
@endpush
