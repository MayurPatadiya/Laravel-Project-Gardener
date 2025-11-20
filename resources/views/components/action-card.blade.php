@props(['icon', 'title', 'link' => '#'])

<div
    {{ $attributes->merge(['class' => 'card border-0 shadow-sm rounded-4 h-100 text-center transition-hover hover-lift']) }}>
    {{-- Reduced padding (p-3) to make the card smaller and tighter --}}
    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">

        {{-- Smaller Icon Circle (40px) & Icon Size (1rem) --}}
        <div class="d-flex align-items-center justify-content-center rounded-circle mb-2 text-success bg-success bg-opacity-10"
            style="width: 42px; height: 42px; font-size: 1.1rem;">
            <i class="{{ $icon }}"></i>
        </div>

        {{-- Smaller Title Font (0.85rem) --}}
        <h6 class="fw-semibold text-dark mb-0 text-nowrap" style="font-size: 0.85rem;">{{ $title }}</h6>

        {{-- Clickable Area --}}
        <a href="{{ $link }}" class="stretched-link"></a>
    </div>
</div>
