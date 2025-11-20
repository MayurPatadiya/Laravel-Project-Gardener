@extends('layouts.admin')

@section('title', 'Services & Add-ons')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary m-0">Manage Services</h2>
            <p class="text-muted m-0">Configure your service offerings and pricing</p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <ul class="nav nav-pills mb-4" id="serviceTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active px-4 py-2 fw-medium" id="categories-tab" data-bs-toggle="pill"
                data-bs-target="#categories" type="button" role="tab" onclick="loadData('service')">
                <i class="fas fa-th-list me-2"></i> Service Categories
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-4 py-2 fw-medium" id="addons-tab" data-bs-toggle="pill" data-bs-target="#addons"
                type="button" role="tab" onclick="loadData('addon')">
                <i class="fas fa-puzzle-piece me-2"></i> Add-ons
            </button>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content" id="serviceTabsContent">

        {{-- Tab 1: Service Categories --}}
        <div class="tab-pane fade show active" id="categories" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-dark">Service Categories</h5>
                    <button class="btn btn-primary btn-sm shadow-sm" onclick="fireModal('service')">
                        <i class="fas fa-plus me-1"></i> Add Category
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Name</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Description</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Duration</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="serviceTableBody" class="border-top-0"></tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tab 2: Add-ons --}}
        <div class="tab-pane fade" id="addons" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-dark">Add-ons</h5>
                    <button class="btn btn-primary btn-sm shadow-sm" onclick="fireModal('addon')">
                        <i class="fas fa-plus me-1"></i> Add Add-on
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Name</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Description</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0">Price</th>
                                <th class="px-4 py-3 text-secondary small fw-bold text-uppercase border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="addonTableBody" class="border-top-0"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const apiBase = '/admin/api/services';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Local storage for quick edit access
    let currentData = []; 

    document.addEventListener('DOMContentLoaded', function() {
        loadData('service'); // Load default tab
    });

    // --- 1. LOAD DATA (Unified) ---
    function loadData(type) {
        // Select the correct table body
        const tbodyId = type === 'service' ? 'serviceTableBody' : 'addonTableBody';
        const tbody = document.getElementById(tbodyId);
        
        tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4">Loading...</td></tr>`;

        fetch(`${apiBase}?type=${type}`)
            .then(res => res.json())
            .then(data => {
                currentData = data; // Save for editing
                renderTable(data, type, tbody);
            });
    }

    function renderTable(data, type, tbody) {
        tbody.innerHTML = '';
        if(data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-muted">No items found.</td></tr>`;
            return;
        }

        data.forEach(item => {
            // Logic: Services show Duration, Addons show Price
            let dynamicCol = type === 'service' 
                ? `<span class="badge bg-light text-dark border">${item.duration} hrs</span>`
                : `<span class="fw-bold text-success">$${parseFloat(item.price).toFixed(2)}</span>`;

            tbody.innerHTML += `
            <tr>
                <td class="px-4 py-3 fw-semibold text-dark">${item.name}</td>
                <td class="px-4 py-3 text-muted text-truncate" style="max-width: 300px;">${item.description}</td>
                <td class="px-4 py-3">${dynamicCol}</td>
                <td class="px-4 py-3 text-end">
                    <button class="btn btn-sm btn-light text-primary me-1" onclick="fireModal('${type}', ${item.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-light text-danger" onclick="deleteItem(${item.id}, '${type}')"><i class="fas fa-trash"></i></button>
                </td>
            </tr>`;
        });
    }

    // --- 2. MODAL (Unified) ---
    async function fireModal(type, id = null) {
        const isEdit = id !== null;
        const item = isEdit ? currentData.find(x => x.id === id) : {};
        
        // Configure fields based on type
        const dynamicField = type === 'service' 
            ? `<label class="form-label small fw-bold text-secondary">Duration (Hours)</label>
               <input id="swal-val" type="number" step="0.5" class="form-control" value="${item.duration || ''}" placeholder="1.5">`
            : `<label class="form-label small fw-bold text-secondary">Price ($)</label>
               <input id="swal-val" type="number" step="0.01" class="form-control" value="${item.price || ''}" placeholder="0.00">`;

        const { value: formValues } = await Swal.fire({
            title: isEdit ? `Edit ${type}` : `Add New ${type}`,
            html: `
            <div class="text-start">
                <label class="form-label small fw-bold text-secondary">Name</label>
                <input id="swal-name" class="form-control mb-3" value="${item.name || ''}">
                
                <label class="form-label small fw-bold text-secondary">Description</label>
                <textarea id="swal-desc" class="form-control mb-3" rows="3">${item.description || ''}</textarea>
                
                ${dynamicField}
            </div>`,
            focusConfirm: false, showCancelButton: true, confirmButtonText: 'Save', confirmButtonColor: '#2e7d32',
            preConfirm: () => {
                return {
                    type: type, // Important: Send type to controller
                    name: document.getElementById('swal-name').value,
                    description: document.getElementById('swal-desc').value,
                    // If service, map val to duration, if addon map to price
                    duration: type === 'service' ? document.getElementById('swal-val').value : null,
                    price: type === 'addon' ? document.getElementById('swal-val').value : null,
                };
            }
        });

        if (formValues) {
            const url = isEdit ? `${apiBase}/${id}` : apiBase;
            const method = isEdit ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(formValues)
            })
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    Swal.fire('Saved!', res.message, 'success');
                    loadData(type); // Refresh the specific tab
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }
    }

    // --- 3. DELETE ---
    function deleteItem(id, type) {
        Swal.fire({
            title: 'Are you sure?', icon: 'warning', showCancelButton: true, 
            confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${apiBase}/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                }).then(res => res.json()).then(res => {
                    Swal.fire('Deleted!', res.message, 'success');
                    loadData(type);
                });
            }
        })
    }
</script>
@endpush    