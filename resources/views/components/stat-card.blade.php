@props(['title', 'value', 'subtext' => null, 'icon' => 'fa-chart-bar', 'color' => 'success'])

<div class="card border-0 shadow-sm h-100 rounded-4 transition-hover">
    <div class="card-body p-4 d-flex align-items-center gap-4">
        {{-- Icon Circle --}}
        <div class="rounded-circle d-flex align-items-center justify-content-center text-{{ $color }} bg-{{ $color }} bg-opacity-10"
            style="width: 64px; height: 64px; font-size: 1.5rem;">
            <i class="fas {{ $icon }}"></i>
        </div>

        {{-- Text Content --}}
        <div>
            <h3 class="fw-bold mb-0 text-dark">{{ $value }}</h3>
            <p class="text-muted mb-0 small fw-medium">{{ $slot }}</p>
            @if ($subtext)
                <small class="text-{{ $color }} fw-bold" style="font-size: 0.75rem;">{{ $subtext }}</small>
            @endif
        </div>
    </div>
</div>
