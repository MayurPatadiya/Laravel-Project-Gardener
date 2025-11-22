@props([
    'type' => 'button',
    'color' => 'primary',
    'size' => null,
    'class' => '',
    'icon' => null,
])

<button type="{{ $type }}"
    class="btn btn-{{ $color }} {{ $size ? 'btn-' . $size : '' }} {{ $class }}">
    @if ($icon)
        <i class="{{ $icon }} me-2"></i>
    @endif
    {{ $slot }}
</button>
