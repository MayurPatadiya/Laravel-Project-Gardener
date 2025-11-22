@extends('layouts.gardener')

@section('title', 'My Schedule')

@push('styles')
    <style>
        /* Schedule Specific Styles */
        .schedule-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 2fr 1fr 1fr;
            gap: 1rem;
            align-items: center;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-active {
            background-color: rgba(76, 175, 80, 0.15);
            color: var(--bs-success);
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .status-inactive {
            background-color: rgba(244, 67, 54, 0.15);
            color: var(--bs-danger);
            border: 1px solid rgba(244, 67, 54, 0.3);
        }

        /* Modal Time Slot Styles */
        .time-slot-row {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #eee;
        }

        .remove-slot-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        /* Toggle Switch */
        .form-check-input:checked {
            background-color: var(--bs-success);
            border-color: var(--bs-success);
        }
    </style>
@endpush

@section('content')
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-primary m-0">Schedule Management</h2>
            <p class="text-muted m-0">Manage your availability and working hours</p>
        </div>
        <div class="d-flex gap-2 w-100 w-md-auto">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" id="searchInput" placeholder="Search schedules...">
            </div>
            <button class="btn btn-primary shadow-sm text-nowrap" onclick="openAddModal()">
                <i class="fas fa-plus me-2"></i> Add Schedule
            </button>
        </div>
    </div>

    {{-- Schedule List Card --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        {{-- Table Header (Desktop) --}}
        <div class="card-header bg-primary text-white border-0 py-3 d-none d-md-block">
            <div class="schedule-grid fw-bold">
                <div><i class="fas fa-tag me-2"></i> Schedule Name</div>
                <div><i class="fas fa-calendar-day me-2"></i> Date</div>
                <div><i class="fas fa-clock me-2"></i> Time Slots</div>
                <div><i class="fas fa-circle me-2"></i> Status</div>
                <div class="text-end"><i class="fas fa-cog me-2"></i> Actions</div>
            </div>
        </div>

        {{-- List Body --}}
        <div class="card-body p-0" id="schedulesList">
            <div class="text-center py-5 text-muted">Loading...</div>
        </div>
    </div>

    {{-- ADD/EDIT MODAL --}}
    <div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add New Schedule</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="scheduleId"> {{-- Hidden ID for Editing --}}
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Schedule Name</label>
                            <input type="text" id="scheduleName" class="form-control bg-light border-0" placeholder="e.g. Morning Shift">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Date</label>
                            <input type="date" id="availabilityDate" class="form-control bg-light border-0">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small d-flex justify-content-between">
                            <span><i class="fas fa-clock text-primary me-2"></i>Working Hours</span>
                            <button class="btn btn-sm btn-link text-decoration-none p-0" onclick="addTimeSlot()">+ Add Slot</button>
                        </label>
                        <div id="timeSlotsContainer"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small d-flex justify-content-between">
                            <span><i class="fas fa-coffee text-warning me-2"></i>Break Times</span>
                            <button class="btn btn-sm btn-link text-decoration-none p-0" onclick="addBreakSlot()">+ Add Break</button>
                        </label>
                        <div id="breakSlotsContainer"></div>
                    </div>

                    <div class="bg-light p-3 rounded-3 d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark small"><i class="fas fa-toggle-on text-primary me-2"></i>Status</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="statusToggle" checked>
                            <label class="form-check-label fw-medium" for="statusToggle" id="statusText">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white p-4 pt-0">
                    <button type="button" class="btn btn-light text-muted" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary px-4" onclick="saveSchedule()">Save Schedule</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // --- CONFIGURATION ---
        const apiBase = '/gardener/api/schedule';
        
        // ERROR 1 FIX: Safe check for CSRF token
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        if (!csrfToken) {
            console.error('CSRF Token not found in layout! Add <meta name="csrf-token" content="{{ csrf_token() }}"> to your head.');
        }
        
        let schedulesData = [];
        // ERROR 2 FIX: Declare variable here, initialize in DOMContentLoaded
        let modal; 

        // --- INIT ---
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Modal AFTER the HTML is loaded
            const modalEl = document.getElementById('scheduleModal');
            if(modalEl) {
                modal = new bootstrap.Modal(modalEl);
            } else {
                console.error('Modal element #scheduleModal not found!');
            }

            loadSchedules();

            // Search Listener
            document.getElementById('searchInput').addEventListener('input', debounce((e) => {
                loadSchedules(e.target.value);
            }, 500));

            // Status Toggle
            document.getElementById('statusToggle').addEventListener('change', function() {
                document.getElementById('statusText').textContent = this.checked ? 'Active' : 'Inactive';
            });
        });

        function debounce(func, wait) {
            let timeout;
            return function() {
                const context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(context, args), wait);
            };
        }

        // --- 1. LOAD DATA ---
        function loadSchedules(search = '') {
            let url = apiBase;
            if(search) url += `?search=${search}`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    schedulesData = data;
                    renderList(data);
                })
                .catch(err => console.error(err));
        }

        function renderList(data) {
            const container = document.getElementById('schedulesList');
            container.innerHTML = '';

            if (!data || data.length === 0) {
                container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                    <p>No schedules found.</p>
                </div>`;
                return;
            }

            data.forEach(s => {
                // Format Slots
                let timeStr = 'No slots';
                
                // Safe parsing if it comes as string
                let timeSlots = s.time_slots;
                if(typeof timeSlots === 'string') {
                    try { timeSlots = JSON.parse(timeSlots); } catch(e) { timeSlots = []; }
                }

                if(timeSlots && timeSlots.length > 0) {
                    timeStr = timeSlots.map(t => `${formatTime(t.from)} - ${formatTime(t.to)}`).join(', ');
                }

                // Status Badge
                const statusBadge = s.status === 'active' ?
                    '<span class="status-badge status-active"><i class="fas fa-check-circle"></i> Active</span>' :
                    '<span class="status-badge status-inactive"><i class="fas fa-times-circle"></i> Inactive</span>';

                const html = `
                <div class="p-3 border-bottom hover-bg-light">
                    <div class="schedule-grid">
                        <div class="fw-bold text-dark">${s.name}</div>
                        <div class="text-muted small">${formatDate(s.date)}</div>
                        <div class="text-muted small"><i class="far fa-clock me-1"></i> ${timeStr}</div>
                        <div>${statusBadge}</div>
                        <div class="text-end">
                            <button class="btn btn-sm btn-light text-primary me-1" onclick="openEdit(${s.id})"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-light text-danger" onclick="deleteSchedule(${s.id})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="d-md-none mt-2 border-top pt-2">
                        <div class="d-flex justify-content-between mb-1"><small class="text-muted">Date:</small> <span>${formatDate(s.date)}</span></div>
                        <div class="d-flex justify-content-between"><small class="text-muted">Status:</small> ${statusBadge}</div>
                    </div>
                </div>`;
                container.innerHTML += html;
            });
        }

        // --- 2. MODAL ACTIONS ---
        function openAddModal() {
            if(!modal) return console.error('Modal not initialized');
            
            document.getElementById('scheduleId').value = ''; // Clear ID
            document.getElementById('modalTitle').textContent = 'Add New Schedule';
            document.getElementById('scheduleName').value = '';
            document.getElementById('availabilityDate').value = '';
            document.getElementById('statusToggle').checked = true;
            
            document.getElementById('timeSlotsContainer').innerHTML = '';
            addTimeSlot('09:00', '17:00'); // Default slot

            document.getElementById('breakSlotsContainer').innerHTML = '';
            addBreakSlot('12:00', '12:30'); // Default break

            modal.show();
        }

        function openEdit(id) {
            if(!modal) return console.error('Modal not initialized');

            const s = schedulesData.find(x => x.id === id);
            if (!s) return;

            document.getElementById('scheduleId').value = s.id;
            document.getElementById('modalTitle').textContent = 'Edit Schedule';
            document.getElementById('scheduleName').value = s.name;
            
            // Date needs YYYY-MM-DD format
            const dateObj = new Date(s.date);
            const dateStr = dateObj.toISOString().split('T')[0];
            document.getElementById('availabilityDate').value = dateStr;
            
            document.getElementById('statusToggle').checked = (s.status === 'active');
            document.getElementById('statusText').textContent = s.status === 'active' ? 'Active' : 'Inactive';

            // Load Slots
            const timeContainer = document.getElementById('timeSlotsContainer');
            timeContainer.innerHTML = '';
            
            let timeSlots = s.time_slots;
            if(typeof timeSlots === 'string') try { timeSlots = JSON.parse(timeSlots); } catch(e) { timeSlots = []; }
            if(timeSlots) timeSlots.forEach(slot => addTimeSlot(slot.from, slot.to));

            const breakContainer = document.getElementById('breakSlotsContainer');
            breakContainer.innerHTML = '';
            
            let breakSlots = s.break_slots;
            if(typeof breakSlots === 'string') try { breakSlots = JSON.parse(breakSlots); } catch(e) { breakSlots = []; }
            if(breakSlots) breakSlots.forEach(slot => addBreakSlot(slot.from, slot.to));

            modal.show();
        }

        function saveSchedule() {
            const id = document.getElementById('scheduleId').value;
            const name = document.getElementById('scheduleName').value;
            const date = document.getElementById('availabilityDate').value;
            const status = document.getElementById('statusToggle').checked ? 'active' : 'inactive';

            // Collect Slots
            const time_slots = collectSlots('timeSlotsContainer', 'time-from', 'time-to');
            const break_slots = collectSlots('breakSlotsContainer', 'break-from', 'break-to');

            if (!name || !date) {
                Swal.fire('Error', 'Name and Date are required', 'error');
                return;
            }

            const payload = { name, date, status, time_slots, break_slots };
            const url = id ? `${apiBase}/${id}` : apiBase;
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    Swal.fire('Saved!', res.message, 'success');
                    modal.hide();
                    loadSchedules();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }

        function deleteSchedule(id) {
            Swal.fire({
                title: 'Are you sure?', text: "Delete this schedule?", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`${apiBase}/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken }
                    })
                    .then(res => res.json())
                    .then(res => {
                        Swal.fire('Deleted!', res.message, 'success');
                        loadSchedules();
                    });
                }
            });
        }

        // --- HELPER FUNCTIONS ---
        function addTimeSlot(from = '', to = '') {
            const html = `
            <div class="time-slot-row d-flex gap-2 align-items-center">
                <input type="time" class="form-control bg-white border time-from" value="${from}">
                <span class="text-muted">to</span>
                <input type="time" class="form-control bg-white border time-to" value="${to}">
                <button class="btn btn-light text-danger remove-slot-btn" onclick="this.closest('.time-slot-row').remove()"><i class="fas fa-times"></i></button>
            </div>`;
            document.getElementById('timeSlotsContainer').insertAdjacentHTML('beforeend', html);
        }

        function addBreakSlot(from = '', to = '') {
            const html = `
            <div class="time-slot-row d-flex gap-2 align-items-center">
                <input type="time" class="form-control bg-white border break-from" value="${from}">
                <span class="text-muted">to</span>
                <input type="time" class="form-control bg-white border break-to" value="${to}">
                <button class="btn btn-light text-danger remove-slot-btn" onclick="this.closest('.time-slot-row').remove()"><i class="fas fa-times"></i></button>
            </div>`;
            document.getElementById('breakSlotsContainer').insertAdjacentHTML('beforeend', html);
        }

        function collectSlots(containerId, fromClass, toClass) {
            const slots = [];
            document.querySelectorAll(`#${containerId} .time-slot-row`).forEach(row => {
                const from = row.querySelector(`.${fromClass}`).value;
                const to = row.querySelector(`.${toClass}`).value;
                if (from && to) slots.push({ from, to });
            });
            return slots;
        }

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function formatTime(timeStr) {
            // Simple 24h to 12h converter (optional)
            return timeStr; 
        }
    </script>
@endpush