@extends('layouts.gardener')

@section('title', 'My Jobs')

@push('styles')
    <style>
        /* --- Job Card Styles --- */
        .job-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border: 1px solid #f0f0f0;
        }

        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
            border-color: transparent;
        }

        /* Status Indicators */
        .status-badge {
            font-size: 0.75rem;
            padding: 0.35em 0.8em;
            font-weight: 600;
            border-radius: 50rem;
        }

        .bg-status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .bg-status-started {
            background-color: #cff4fc;
            color: #055160;
        }

        .bg-status-completed {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        /* Checklist */
        .checklist-item {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .checklist-item:hover {
            background-color: #f8f9fa;
        }

        .form-check-input:checked+.form-check-label {
            text-decoration: line-through;
            color: #6c757d;
        }
    </style>
@endpush

@section('content')
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-primary m-0">Job Management</h2>
            <p class="text-muted m-0">Track and manage your booking requests</p>
        </div>
        <a href="#" class="text-decoration-none fw-bold text-primary small" onclick="viewAll()">View All History <i
                class="fas fa-arrow-right ms-1"></i></a>
    </div>

    {{-- Job Requests Grid --}}
    <div class="row g-4" id="jobsContainer">
        {{-- JS Populated --}}
    </div>

    {{-- JOB DETAILS MODAL --}}
    <div class="modal fade" id="jobDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold text-dark">Job Details</h5>
                        <p class="text-muted small mb-0" id="modalClientSubtitle">Client: ...</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">
                    <div class="card bg-light border-0 rounded-3 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-tasks me-2"></i>Client Checklist</h6>
                            <div class="d-flex flex-column gap-2" id="checklistContainer">
                                {{-- Dynamic Checklist --}}
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // --- DATA ---
        const jobs = [{
                id: 1,
                client: "David L.",
                date: "Mon, Oct 26 @ 3:00 PM",
                service: "Full Garden Maintenance",
                price: "$85.00",
                status: "pending",
                tasks: ["Mow front lawn", "Trim hedges", "Water plants", "Clean pathway"]
            },
            {
                id: 2,
                client: "Emily W.",
                date: "Tue, Oct 27 @ 10:00 AM",
                service: "Pest Control",
                price: "$50.00",
                status: "pending",
                tasks: ["Inspect rose bushes", "Apply organic pesticide", "Check soil health"]
            },
            {
                id: 3,
                client: "Robert K.",
                date: "Wed, Oct 28 @ 2:00 PM",
                service: "Lawn Mowing",
                price: "$45.00",
                status: "pending",
                tasks: ["Mow backyard", "Edging", "Bag clippings"]
            }
        ];

        // --- INIT ---
        document.addEventListener('DOMContentLoaded', () => {
            renderJobs();
        });

        // --- RENDER ---
        function renderJobs() {
            const container = document.getElementById('jobsContainer');
            container.innerHTML = '';

            if (jobs.length === 0) {
                container.innerHTML =
                    `<div class="col-12 text-center py-5 text-muted"><i class="fas fa-check-circle fa-3x mb-3 opacity-25"></i><p>All jobs completed!</p></div>`;
                return;
            }

            jobs.forEach(job => {
                let statusBadge = '';
                let actionBtn = '';

                if (job.status === 'pending') {
                    statusBadge = `<span class="status-badge bg-status-pending">Pending</span>`;
                    actionBtn =
                        `<button class="btn btn-success btn-sm w-100 fw-bold shadow-sm" onclick="updateStatus(${job.id}, 'started')"><i class="fas fa-play me-2"></i>Start</button>`;
                } else if (job.status === 'started') {
                    statusBadge = `<span class="status-badge bg-status-started">In Progress</span>`;
                    actionBtn =
                        `<button class="btn btn-primary btn-sm w-100 fw-bold shadow-sm" onclick="updateStatus(${job.id}, 'completed')"><i class="fas fa-check-double me-2"></i>Complete</button>`;
                }

                const html = `
                <div class="col-md-6 col-xl-4" id="job-card-${job.id}">
                    <div class="card job-card h-100 rounded-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">${job.client}</h5>
                                    ${statusBadge}
                                </div>
                                <div class="text-end">
                                    <h4 class="fw-bold text-success mb-0">${job.price}</h4>
                                    <small class="text-muted">Est. Earn</small>
                                </div>
                            </div>

                            <div class="bg-light rounded-3 p-3 mb-4">
                                <div class="d-flex align-items-center mb-2 text-secondary">
                                    <i class="fas fa-calendar-alt me-3 text-primary" style="width:20px"></i> 
                                    <span class="fw-medium">${job.date}</span>
                                </div>
                                <div class="d-flex align-items-center text-secondary">
                                    <i class="fas fa-leaf me-3 text-success" style="width:20px"></i>
                                    <span class="fw-medium">${job.service}</span>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <button class="btn btn-light btn-sm w-100 text-primary fw-bold" onclick="viewDetails(${job.id})"><i class="fas fa-eye"></i> View</button>
                                </div>
                                <div class="col-4">
                                    <a href="tel:+1234567890" class="btn btn-light btn-sm w-100 text-info fw-bold"><i class="fas fa-phone"></i> Call</a>
                                </div>
                                <div class="col-4">
                                    ${actionBtn} <!-- Dynamic Action Button -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
                container.insertAdjacentHTML('beforeend', html);
            });
        }

        // --- LOGIC ---
        function updateStatus(id, newStatus) {
            const jobIndex = jobs.findIndex(j => j.id === id);
            if (jobIndex === -1) return;

            if (newStatus === 'completed') {
                Swal.fire({
                    title: 'Complete Job?',
                    text: "Have you finished all tasks?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2e7d32',
                    confirmButtonText: 'Yes, Complete'
                }).then((result) => {
                    if (result.isConfirmed) {
                        jobs.splice(jobIndex, 1); // Remove completed job from active list
                        renderJobs();
                        Swal.fire({
                            icon: 'success',
                            title: 'Great Job!',
                            text: 'Job marked as completed.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            } else {
                // Pending -> Started
                jobs[jobIndex].status = newStatus;
                renderJobs();
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                Toast.fire({
                    icon: 'info',
                    title: 'Job Started'
                });
            }
        }

        const jobModal = new bootstrap.Modal(document.getElementById('jobDetailsModal'));

        function viewDetails(id) {
            const job = jobs.find(j => j.id === id);
            if (!job) return;

            document.getElementById('modalClientSubtitle').innerText = `Client: ${job.client}`;

            const checklistContainer = document.getElementById('checklistContainer');
            checklistContainer.innerHTML = '';

            job.tasks.forEach((task, index) => {
                const taskId = `task-${job.id}-${index}`;
                checklistContainer.innerHTML += `
                <div class="checklist-item p-2 rounded d-flex align-items-center">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" id="${taskId}">
                        <label class="form-check-label ms-2 user-select-none" for="${taskId}">
                            ${task}
                        </label>
                    </div>
                </div>`;
            });

            jobModal.show();
        }

        function viewAll() {
            Swal.fire({
                icon: 'info',
                title: 'Feature Coming Soon',
                text: 'Job history view is under development.',
                confirmButtonColor: '#2e7d32'
            });
        }
    </script>
@endpush
