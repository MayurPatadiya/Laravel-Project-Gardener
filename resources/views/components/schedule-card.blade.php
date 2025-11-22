@props(['time', 'service', 'client', 'address'])

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <span class="badge bg-light text-dark border fw-medium mb-2">{{ $time }}</span>
                <h5 class="fw-bold text-primary mb-0">{{ $service }}</h5>
            </div>
            <div class="dropdown">
                <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                    <li><a class="dropdown-item" href="#"><i
                                class="fas fa-info-circle me-2 text-primary"></i>Details</a></li>
                    <li><a class="dropdown-item" href="#"><i
                                class="fas fa-map-marker-alt me-2 text-danger"></i>Navigate</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold"
                style="width: 40px; height: 40px;">
                {{ substr($client, 0, 2) }}
            </div>
            <div>
                <h6 class="fw-bold mb-0 text-dark">{{ $client }}</h6>
                <small class="text-muted"><i class="fas fa-map-pin me-1"></i> {{ $address }}</small>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm flex-grow-1 rounded-3 details-btn"
                data-client="{{ $client }}" data-service="{{ $service }}" data-time="{{ $time }}"
                data-address="{{ $address }}">
                Details
            </button>
            <button class="btn btn-success btn-sm flex-grow-1 rounded-3 text-white">
                <i class="fas fa-directions me-1"></i> Map
            </button>
        </div>
    </div>
</div>
