@extends('layouts.gardener')

@section('title', 'My Profile')

@section('content')
    <div class="container-fluid px-0">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">My Profile</h3>
                <p class="text-muted mb-0">Manage your personal and professional information</p>
            </div>
            {{-- Edit Trigger using SweetAlert2 --}}
            <button onclick="showEditModal()" class="btn btn-outline-primary">
                <i class="fas fa-edit me-2"></i>Edit Profile
            </button>
        </div>

        <div class="row g-4">
            <!-- Left Column: Identity Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <div class="position-relative d-inline-block mb-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fs-1 fw-bold mx-auto"
                                style="width: 120px; height: 120px; border: 4px solid #e8f5e9;">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-2">
                            </div>
                        </div>

                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-3">Gardener</p>

                        <div class="d-flex justify-content-center gap-2 mb-4">
                            @php
                                $statusClass = match ($gardener->status ?? 'pending') {
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    default => 'warning',
                                };
                            @endphp
                            <span
                                class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} px-3 py-2 rounded-pill text-capitalize">
                                <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                {{ $gardener->status ?? 'Pending' }}
                            </span>
                        </div>

                        <hr class="my-4">

                        <div class="text-start">
                            <div class="mb-3">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Email
                                    Address</small>
                                <div class="d-flex align-items-center mt-1">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <span class="text-dark">{{ $user->email }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Phone
                                    Number</small>
                                <div class="d-flex align-items-center mt-1">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <span class="text-dark">{{ $user->phone ?? 'Not provided' }}</span>
                                </div>
                            </div>

                            <div class="mb-0">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Member
                                    Since</small>
                                <div class="d-flex align-items-center mt-1">
                                    <i class="fas fa-calendar text-primary me-2"></i>
                                    <span class="text-dark">{{ $user->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Professional Details -->
            <div class="col-lg-8">
                <!-- 1. Bio & Stats -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold m-0 text-primary"><i class="fas fa-briefcase me-2"></i>Professional Overview</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Experience Level</small>
                                    <div class="fw-bold fs-5">{{ $gardener->experience_level ?? 'N/A' }} Years</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Hourly Rate</small>
                                    <div class="fw-bold fs-5">${{ $gardener->hourly_rate ?? '0.00' }} / hr</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2">About Me</label>
                            <p class="text-muted bg-light p-3 rounded border-0 mb-0"
                                style="font-size: 0.95rem; line-height: 1.6;">
                                {{ $gardener->bio ?? 'No bio provided yet.' }}
                            </p>
                        </div>

                        <div>
                            <label class="fw-bold mb-2">Skills & Expertise</label>
                            <div class="d-flex flex-wrap gap-2">
                                @if ($gardener && $gardener->skills)
                                    @php
                                        // Handle JSON decoding safely
                                        $skills = is_string($gardener->skills)
                                            ? json_decode($gardener->skills, true)
                                            : $gardener->skills;
                                    @endphp
                                    @foreach ($skills as $skill)
                                        <span
                                            class="badge bg-white border border-primary text-primary py-2 px-3 rounded-pill fw-normal">
                                            <i class="fas fa-check-circle me-1"></i> {{ $skill }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">No skills listed.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. KYC Documents -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold m-0 text-primary"><i class="fas fa-id-card me-2"></i>Verification Documents</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded hover-bg-light">
                                    <div class="bg-light rounded p-3 me-3 text-primary">
                                        <i class="fas fa-file-alt fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-bold">Government ID</h6>
                                        <span class="badge bg-success bg-opacity-10 text-success">Uploaded</span>
                                    </div>
                                    <button
                                        onclick="viewDocument('{{ route('gardener.document', ['type' => 'kyc_id']) }}', 'Government ID')"
                                        class="btn btn-sm btn-light text-primary"
                                        {{ empty($gardener->kyc_id_path) ? 'disabled' : '' }}>
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded hover-bg-light">
                                    <div class="bg-light rounded p-3 me-3 text-primary">
                                        <i class="fas fa-map-marker-alt fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-bold">Proof of Address</h6>
                                        <span class="badge bg-success bg-opacity-10 text-success">Uploaded</span>
                                    </div>
                                    <button
                                        onclick="viewDocument('{{ route('gardener.document', ['type' => 'kyc_address']) }}', 'Address Proof')"
                                        class="btn btn-sm btn-light text-primary"
                                        {{ empty($gardener->kyc_address_path) ? 'disabled' : '' }}>
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // SweetAlert2 Logic for "Coming Soon"
            function showEditModal() {
                Swal.fire({
                    icon: 'info',
                    title: 'Edit Mode',
                    text: 'Profile editing functionality is coming in the next update!',
                    confirmButtonColor: '#2e7d32',
                    confirmButtonText: 'Got it'
                });
            }

            // SweetAlert2 Logic for Viewing Documents
            function viewDocument(url, title) {

                Swal.fire({
                    title: title,
                    imageUrl: url,
                    imageAlt: title,
                    imageHeight: 400,
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        image: 'rounded border'
                    },
                    footer: '<a href="' + url +
                        '" target="_blank" class="text-primary text-decoration-none"><i class="fas fa-download me-1"></i> Download Original</a>'
                });
            }
        </script>
    @endpush
@endsection
