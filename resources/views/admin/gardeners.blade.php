@extends('layouts.admin')

@section('title', 'Gardeners Management')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-primary m-0">Gardeners Management</h2>
            <p class="text-muted m-0">Manage approval requests and active gardener profiles</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm" onclick="exportData()">
                <i class="fas fa-download me-2"></i> Export
            </button>
            <button class="btn btn-primary shadow-sm" onclick="fireAddGardenerModal()">
                <i class="fas fa-plus me-2"></i> Add Gardener
            </button>
        </div>
    </div>

    {{-- 1. STATS GRID --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-dark" id="statActive">0</h3>
                        <p class="text-muted mb-0 small fw-medium">Active Gardeners</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-dark" id="statPending">0</h3>
                        <p class="text-muted mb-0 small fw-medium">Pending Approval</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-dark">4.7</h3>
                        <p class="text-muted mb-0 small fw-medium">Average Rating</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-dark" id="statTotal">0</h3>
                        <p class="text-muted mb-0 small fw-medium">Total Profiles</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. FILTERS & TABS CONTAINER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            {{-- Filters Row --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">Filters</h5>
                <a href="#" class="text-decoration-none fw-medium text-primary small" onclick="resetFilters()">Clear Filters</a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0" id="searchInput"
                            placeholder="Search by name or email...">
                    </div>
                </div>
                {{-- Note: Status filtering is handled by the Tabs below, but we keep search here --}}
            </div>

            {{-- Tabs --}}
            <ul class="nav nav-pills nav-fill gap-2 p-1 bg-light rounded-3" id="gardenerTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-3 fw-medium small" data-status="all" onclick="changeTab('all')">
                        All Gardeners
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 fw-medium small" data-status="pending" onclick="changeTab('pending')">
                        Pending <span class="badge bg-warning text-dark ms-2 shadow-sm" id="tabCountPending">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 fw-medium small" data-status="active" onclick="changeTab('active')">
                        Active <span class="badge bg-success text-white ms-2 shadow-sm" id="tabCountActive">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 fw-medium small" data-status="inactive" onclick="changeTab('inactive')">
                        Inactive
                    </button>
                </li>
            </ul>
        </div>
    </div>

    {{-- 3. DATA TABLE --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
             <div>
                <h5 class="fw-bold m-0 text-dark">Gardener List</h5>
                <p class="text-muted small m-0" id="showingText">Loading...</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-4 py-3 fw-bold border-0">Gardener</th>
                        <th class="px-4 py-3 fw-bold border-0">Specialization</th>
                        <th class="px-4 py-3 fw-bold border-0">Rate</th>
                        <th class="px-4 py-3 fw-bold border-0">Experience</th>
                        <th class="px-4 py-3 fw-bold border-0">Status</th>
                        <th class="px-4 py-3 fw-bold border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="gardenersTableBody" class="border-top-0">
                    {{-- JS Populated --}}
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="card-footer bg-white border-0 p-4 d-flex justify-content-between align-items-center">
            <button class="btn btn-light btn-sm text-muted" disabled><i class="fas fa-chevron-left me-1"></i> Previous</button>
            <div class="d-flex gap-1">
                <button class="btn btn-primary btn-sm">1</button>
            </div>
            <button class="btn btn-light btn-sm text-primary" disabled>Next <i class="fas fa-chevron-right ms-1"></i></button>
        </div>
    </div>

    {{-- 4. VIEW DETAILS MODAL --}}
{{-- 4. VIEW DETAILS MODAL --}}
<div class="modal fade" id="viewGardenerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-primary">Gardener Full Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                {{-- Header: Avatar & Name --}}
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-2 fw-bold shadow-sm"
                        style="width: 80px; height: 80px;" id="modalAvatar">--</div>
                    <div>
                        <h4 class="fw-bold text-dark mb-1" id="modalName">--</h4>
                        <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i><span id="modalEmail">--</span></p>
                        <span class="badge" id="modalStatus">--</span>
                    </div>
                </div>

                {{-- Row 1: Stats (Rate, Experience) --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Hourly Rate</small>
                            <h4 class="fw-bold text-success m-0 mt-1" id="modalRate">--</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Experience Level</small>
                            <h4 class="fw-bold text-primary m-0 mt-1" id="modalExp">--</h4>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Bio --}}
                <div class="mb-4">
                    <h6 class="fw-bold text-secondary small text-uppercase mb-2">About / Bio</h6>
                    <div class="p-3 bg-light rounded-3 border text-muted" id="modalBio">
                        No bio information available.
                    </div>
                </div>

                {{-- Row 3: Skills (Array Loop) --}}
                <div class="mb-4">
                    <h6 class="fw-bold text-secondary small text-uppercase mb-2">Skills & Expertise</h6>
                    <div id="modalSkills" class="d-flex flex-wrap gap-2">
                        {{-- Skills inserted here via JS --}}
                    </div>
                </div>

                {{-- Row 4: KYC Documents --}}
                <div>
                    <h6 class="fw-bold text-secondary small text-uppercase mb-2">KYC Documents</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <i class="fas fa-id-card text-primary me-2"></i>
                                        <span class="fw-medium">ID Proof</span>
                                    </div>
                                    <span id="badgeKycId" class="badge bg-secondary">Not Uploaded</span>
                                </div>
                                <div id="kycIdImage" class="text-center">
                                    {{-- KYC ID image will be inserted here --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        <span class="fw-medium">Address Proof</span>
                                    </div>
                                    <span id="badgeKycAddr" class="badge bg-secondary">Not Uploaded</span>
                                </div>
                                <div id="kycAddressImage" class="text-center">
                                    {{-- KYC Address image will be inserted here --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light text-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // --- CONFIGURATION ---
    // Ensure this route exists in your web.php inside api group
    const apiBase = '/admin/api/gardeners'; 
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Global variable to track current tab status
    let currentStatusFilter = 'all';

    // --- INITIALIZATION ---
    $(document).ready(function() {
        loadGardeners();

        // Event Listeners
        $('#searchInput').on('input', debounce(filterData, 500));

        // Initialize Modal
        window.viewModal = new bootstrap.Modal(document.getElementById('viewGardenerModal'));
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

    function changeTab(status) {
        // Update UI classes
        $('#gardenerTabs .nav-link').removeClass('active');
        $(`#gardenerTabs button[data-status="${status}"]`).addClass('active');
        
        // Set filter and reload
        currentStatusFilter = status;
        filterData();
    }

    // --- CORE DATA FUNCTIONS ---
    function loadGardeners() {
        filterData(); // Initial load uses filterData logic
    }

    function filterData() {
        const search = $('#searchInput').val();
        // We use the currentStatusFilter variable which is updated by tabs
        
        $.ajax({
            url: apiBase, 
            method: 'GET',
            data: { 
                search: search, 
                status: currentStatusFilter
            },
            dataType: 'json',
            success: function(response) {
                // Assuming response is the array of gardeners from controller
                // If your controller returns {data: [...], total: x}, adjust accordingly.
                // Based on previous code, it returns direct array.
                renderTable(response);
                updateStats(response); 
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                $('#gardenersTableBody').html('<tr><td colspan="6" class="text-center text-danger py-4">Failed to load data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        const tbody = $('#gardenersTableBody');
        tbody.empty();

        if (!data || data.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No gardeners found matching your filters.</td></tr>');
            $('#showingText').text('Showing 0 gardeners');
            return;
        }

        $('#showingText').text(`Showing ${data.length} gardeners`);

        data.forEach(g => {
            // Status Badge Logic
            let badgeClass = 'bg-secondary bg-opacity-10 text-secondary';
            if (g.status === 'active') badgeClass = 'bg-success-subtle text-success';
            else if (g.status === 'pending') badgeClass = 'bg-warning-subtle text-warning';
            else if (g.status === 'inactive') badgeClass = 'bg-danger-subtle text-danger';
            
            let statusLabel = g.status.charAt(0).toUpperCase() + g.status.slice(1);

            // Action Buttons Logic
            let actions = `<button class="btn btn-sm btn-light text-primary me-1" onclick="viewGardener(${g.id})" title="View Profile"><i class="fas fa-eye"></i></button>`;

            if (g.status === 'pending') {
                actions += `
                    <button class="btn btn-sm btn-success text-white me-1" onclick="approveGardener(${g.id})" title="Approve"><i class="fas fa-check"></i></button>
                    <button class="btn btn-sm btn-danger text-white" onclick="rejectGardener(${g.id})" title="Reject"><i class="fas fa-times"></i></button>
                `;
            } else {
                actions += `<button class="btn btn-sm btn-light text-danger" onclick="rejectGardener(${g.id})" title="Delete"><i class="fas fa-trash"></i></button>`;
            }

            tbody.append(`
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-6 shadow-sm" 
                                 style="width: 40px; height: 40px;">${g.avatar}</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">${g.name}</h6>
                                <small class="text-muted">${g.email}</small>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-muted">${g.spec}</td>
                    <td class="px-4 py-3 fw-bold text-dark">$${g.rate}/hr</td>
                    <td class="px-4 py-3 text-muted">${g.exp}</td>
                    <td class="px-4 py-3"><span class="badge rounded-pill ${badgeClass} px-3 py-2">${statusLabel}</span></td>
                    <td class="px-4 py-3 text-end">${actions}</td>
                </tr>
            `);
        });
    }

    // Note: This is a client-side stat update for the specific view. 
    // Ideally, the API should return these counts if pagination is involved.
    function updateStats(data) {
        // Since 'data' here might be filtered by tabs, we might not get accurate counts for OTHER tabs.
        // However, if we are on 'All', we can count them.
        if(currentStatusFilter === 'all') {
            const active = data.filter(g => g.status === 'active').length;
            const pending = data.filter(g => g.status === 'pending').length;
            
            $('#statActive').text(active);
            $('#statPending').text(pending);
            $('#statTotal').text(data.length);
            
            $('#tabCountActive').text(active);
            $('#tabCountPending').text(pending);
        }
    }

    function resetFilters() {
        $('#searchInput').val('');
        changeTab('all'); // This resets status and reloads
    }

    // --- ACTION FUNCTIONS ---

    // 1. View Modal
// Update the viewGardener function to include KYC image display
function viewGardener(id) {
    // Show loading state
    $('#modalName').text('Loading...');
    $('#modalSkills').empty();
    
    window.viewModal.show();

    // AJAX Call to fetch single gardener details
    $.ajax({
        url: `${apiBase}/${id}`,
        method: 'GET',
        success: function(response) {
            if(response.success) {
                const g = response.data;

                // 1. Basic Info
                $('#modalName').text(g.name);
                $('#modalEmail').text(g.email);
                $('#modalAvatar').text(getInitials(g.name));
                
                // 2. Stats - FIX: Use experience_level instead of exp
                $('#modalRate').text('$' + parseFloat(g.hourly_rate).toFixed(2) + '/hr');
                $('#modalExp').text(g.experience_level); // Fixed this line
                
                // 3. Bio (Handle null)
                $('#modalBio').text(g.bio ? g.bio : 'No bio provided by this gardener.');

                // 4. Status Badge
                const badge = $('#modalStatus');
                badge.text(g.status.toUpperCase());
                let badgeClass = g.status === 'active' ? 'bg-success bg-opacity-10 text-success' : 
                                 g.status === 'pending' ? 'bg-warning bg-opacity-10 text-warning' : 'bg-secondary';
                badge.removeClass().addClass(`badge rounded-pill px-3 py-2 ${badgeClass}`);

                // 5. Skills Loop
                const skillsDiv = $('#modalSkills');
                skillsDiv.empty();
                
                // Handle skills array (it might be a string that needs parsing)
                let skillsArray = [];
                if (typeof g.skills === 'string') {
                    try {
                        skillsArray = JSON.parse(g.skills);
                    } catch (e) {
                        skillsArray = g.skills.split(',').map(skill => skill.trim());
                    }
                } else if (Array.isArray(g.skills)) {
                    skillsArray = g.skills;
                }
                
                if (skillsArray && skillsArray.length > 0) {
                    skillsArray.forEach(skill => {
                        skillsDiv.append(
                            `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-3 py-2">${skill}</span>`
                        );
                    });
                } else {
                    skillsDiv.append('<span class="text-muted small fst-italic">No skills listed</span>');
                }

                // 6. KYC Documents with Images
                updateKycSection('#kycIdImage', '#badgeKycId', g.has_kyc_id, g.id, 'id');
                updateKycSection('#kycAddressImage', '#badgeKycAddr', g.has_kyc_address, g.id, 'address');
            }
        },
        error: function() {
            Swal.fire('Error', 'Could not fetch gardener details', 'error');
        }
    });
}

// New function to handle KYC image display
// Update the KYC section in viewGardener function
function updateKycSection(imageContainer, badgeSelector, hasKyc, imageUrl, kycType) {
    const badge = $(badgeSelector);
    
    if (hasKyc && imageUrl) {
        badge.text('Uploaded').removeClass('bg-secondary').addClass('bg-success');
        
        $(imageContainer).html(`
            <img src="${imageUrl}" alt="KYC ${kycType} Document" 
                 class="img-fluid rounded border" style="max-height: 200px;">
            <div class="mt-2">
                <a href="${imageUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-expand me-1"></i> View Full Size
                </a>
            </div>
        `);
    } else {
        badge.text('Not Uploaded').removeClass('bg-success').addClass('bg-secondary');
        $(imageContainer).html(`
            <div class="text-muted py-4">
                <i class="fas fa-file-upload fa-2x mb-2"></i>
                <p class="small m-0">No ${kycType} proof uploaded</p>
            </div>
        `);
    }
}

// In the viewGardener success callback, update the KYC calls:
updateKycSection('#kycIdImage', '#badgeKycId', g.has_kyc_id, g.kyc_id_url, 'id');
updateKycSection('#kycAddressImage', '#badgeKycAddr', g.has_kyc_address, g.kyc_address_url, 'address');

// Helper for KYC Badges
    function updateKycBadge(selector, exists) {
        const el = $(selector);
        if (exists) {
            el.text('Uploaded').removeClass('bg-secondary').addClass('bg-success');
        } else {
            el.text('Missing').removeClass('bg-success').addClass('bg-danger');
        }
    }

    // Helper for Avatar Initials
    function getInitials(name) {
        if(!name) return 'U';
        return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
    }
    // 2. Approve
    function approveGardener(id) {
        Swal.fire({
            title: 'Approve Gardener?',
            text: "They will be able to accept jobs immediately.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2e7d32',
            confirmButtonText: 'Yes, Approve'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${apiBase}/${id}/approve`,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function(res) {
                        if(res.success) {
                            Swal.fire('Approved!', res.message, 'success');
                            filterData(); // Refresh
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Request failed.', 'error');
                    }
                });
            }
        });
    }

    // 3. Reject / Delete
    function rejectGardener(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action will remove the gardener profile.",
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
                            filterData(); // Refresh
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Request failed.', 'error');
                    }
                });
            }
        });
    }

    function fireAddGardenerModal() {
        Swal.fire({
            icon: 'info',
            title: 'Feature Pending',
            text: 'Use the public registration form to add gardeners for now.',
        });
    }

    function exportData() {
        Swal.fire({
            icon: 'info',
            title: 'Exporting...',
            text: 'Download starting...',
            timer: 1500,
            showConfirmButton: false
        });
    }
</script>
@endpush