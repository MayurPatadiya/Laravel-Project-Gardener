@props(['client', 'date', 'service', 'price'])

<div class="card border-0 shadow-sm rounded-4 h-100 request-card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h6 class="fw-bold text-dark mb-1 request-client">{{ $client }}</h6>
                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">New Request</span>
            </div>
            <div class="text-end">
                <h5 class="fw-bold text-success mb-0">{{ $price }}</h5>
                <small class="text-muted">Est. Earn</small>
            </div>
        </div>

        <div class="bg-light p-3 rounded-3 mb-3">
            <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                <i class="fas fa-calendar-alt text-primary"></i> {{ $date }}
            </div>
            <div class="d-flex align-items-center gap-2 text-muted small">
                <i class="fas fa-leaf text-success"></i> {{ $service }}
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-danger text-white btn-sm flex-grow-1 fw-medium btn-reject">
                Reject
            </button>

            <button class="btn btn-primary btn-sm flex-grow-1 fw-medium btn-accept">Accept</button>
        </div>
    </div>
</div>
