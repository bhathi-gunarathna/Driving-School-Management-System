@props([
    'variant' => 'info',
])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error'   => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info'    => 'border-blue-200 bg-blue-50 text-blue-800',
    ];
    $style = $styles[$variant] ?? $styles['info'];
@endphp

<div role="status" {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 text-sm font-medium $style"]) }}>
    {{ $slot }}
</div>
