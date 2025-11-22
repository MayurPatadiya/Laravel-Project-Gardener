@extends('layouts.admin')

@section('title', 'Coupons Management')

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary m-0">Coupons & Discounts</h2>
            <p class="text-muted m-0">Manage promo codes and special offers</p>
        </div>
        <button class="btn btn-primary shadow-sm" onclick="fireCouponModal()">
            <i class="fas fa-plus me-2"></i> Create Coupon
        </button>
    </div>

    {{-- COUPONS TABLE --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold m-0 text-dark">Active Coupons</h5>
            <div class="input-group" style="max-width: 250px;">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control bg-light border-start-0" id="searchInput" placeholder="Search code...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-4 py-3 fw-bold border-0">Code</th>
                        <th class="px-4 py-3 fw-bold border-0">Discount Type</th>
                        <th class="px-4 py-3 fw-bold border-0">Value</th>
                        <th class="px-4 py-3 fw-bold border-0">Expires At</th>
                        <th class="px-4 py-3 fw-bold border-0">Status</th>
                        <th class="px-4 py-3 fw-bold border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="couponsTableBody" class="border-top-0">
                    <tr><td colspan="6" class="text-center py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // --- CONFIGURATION ---
    const apiBase = '/admin/api/coupons';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    let couponsData = [];

    document.addEventListener('DOMContentLoaded', function() {
        loadCoupons();
        
        // Search Listener
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            const filtered = couponsData.filter(c => c.code.toLowerCase().includes(term));
            renderTable(filtered);
        });
    });

    // --- 1. LOAD DATA ---
    function loadCoupons() {
        fetch(apiBase)
            .then(res => res.json())
            .then(data => {
                couponsData = data;
                renderTable(data);
            });
    }

    function renderTable(data) {
        const tbody = document.getElementById('couponsTableBody');
        tbody.innerHTML = '';

        if(data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">No coupons found.</td></tr>`;
            return;
        }

        data.forEach(c => {
            // Formatting Logic
            const typeBadge = c.type === 'percentage' 
                ? `<span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-10">Percentage</span>` 
                : `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10">Fixed Amount</span>`;
            
            const valueDisplay = c.type === 'percentage' ? `${c.value}%` : `$${parseFloat(c.value).toFixed(2)}`;
            
            const statusBadge = c.status 
                ? `<span class="badge bg-success-subtle text-success rounded-pill">Active</span>` 
                : `<span class="badge bg-secondary-subtle text-secondary rounded-pill">Inactive</span>`;

            const dateDisplay = c.expires_at ? new Date(c.expires_at).toLocaleDateString() : '<span class="text-muted fst-italic">No Expiry</span>';

            tbody.innerHTML += `
            <tr>
                <td class="px-4 py-3">
                    <span class="fw-bold text-dark font-monospace bg-light px-2 py-1 rounded border">${c.code}</span>
                </td>
                <td class="px-4 py-3">${typeBadge}</td>
                <td class="px-4 py-3 fw-bold text-dark">${valueDisplay}</td>
                <td class="px-4 py-3 text-dark">${dateDisplay}</td>
                <td class="px-4 py-3">${statusBadge}</td>
                <td class="px-4 py-3 text-end">
                    <button class="btn btn-sm btn-light text-primary me-1" onclick="fireCouponModal(${c.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-light text-danger" onclick="deleteCoupon(${c.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>`;
        });
    }

    // --- 2. ADD / EDIT MODAL ---
    async function fireCouponModal(id = null) {
        const isEdit = id !== null;
        const data = isEdit ? couponsData.find(c => c.id === id) : { 
            code: '', type: 'fixed', value: '', expires_at: '', status: 1 
        };

        // Date formatting for input field (YYYY-MM-DD)
        let dateValue = '';
        if (data.expires_at) {
            dateValue = new Date(data.expires_at).toISOString().split('T')[0];
        }

        const { value: formValues } = await Swal.fire({
            title: isEdit ? 'Edit Coupon' : 'Create New Coupon',
            html: `
            <div class="text-start">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Coupon Code</label>
                    <input id="swal-code" class="form-control text-uppercase" placeholder="e.g. SALE50" value="${data.code}">
                </div>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Type</label>
                        <select id="swal-type" class="form-select">
                            <option value="fixed" ${data.type === 'fixed' ? 'selected' : ''}>Fixed Amount ($)</option>
                            <option value="percentage" ${data.type === 'percentage' ? 'selected' : ''}>Percentage (%)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Value</label>
                        <input id="swal-value" type="number" step="0.01" class="form-control" placeholder="0.00" value="${data.value}">
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Expiry Date</label>
                        <input id="swal-date" type="date" class="form-control" value="${dateValue}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Status</label>
                        <select id="swal-status" class="form-select">
                            <option value="1" ${data.status ? 'selected' : ''}>Active</option>
                            <option value="0" ${!data.status ? 'selected' : ''}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>`,
            focusConfirm: false, 
            showCancelButton: true, 
            confirmButtonText: 'Save Coupon', 
            confirmButtonColor: '#2e7d32',
            preConfirm: () => {
                const code = document.getElementById('swal-code').value;
                const value = document.getElementById('swal-value').value;
                
                if (!code || !value) {
                    Swal.showValidationMessage('Code and Value are required');
                    return false;
                }
                return {
                    code: code.toUpperCase(),
                    type: document.getElementById('swal-type').value,
                    value: value,
                    expires_at: document.getElementById('swal-date').value || null,
                    status: document.getElementById('swal-status').value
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
                    loadCoupons();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }
    }

    // --- 3. DELETE ---
    function deleteCoupon(id) {
        Swal.fire({
            title: 'Delete Coupon?', 
            text: "This action cannot be undone.", 
            icon: 'warning',
            showCancelButton: true, 
            confirmButtonColor: '#d33', 
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${apiBase}/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                }).then(res => res.json()).then(res => {
                    if(res.success) {
                        Swal.fire('Deleted!', res.message, 'success');
                        loadCoupons();
                    } else {
                        Swal.fire('Error', 'Could not delete coupon', 'error');
                    }
                });
            }
        })
    }
</script>
@endpush