@props([
    'tone' => 'success',
])

@php
    $toneClass = match ($tone) {
        'warning' => 'text-bg-warning',
        'danger' => 'text-bg-danger',
        'info' => 'text-bg-info',
        default => 'text-bg-success',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge rounded-pill '.$toneClass]) }}>
    {{ $slot }}
</span>
