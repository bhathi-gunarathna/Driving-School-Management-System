@props([
    'variant' => 'neutral',
    'size' => 'sm',
])

@php
    $variants = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'danger'  => 'border-red-200 bg-red-50 text-red-700',
        'info'    => 'border-sky-200 bg-sky-50 text-sky-700',
        'blue'    => 'border-blue-200 bg-blue-50 text-blue-700',
        'navy'    => 'border-slate-300 bg-[#172554]/5 text-[#172554]',
        'neutral' => 'border-slate-200 bg-slate-100 text-slate-700',
    ];
    $sizes = [
        'xs' => 'px-2 py-0.5 text-[11px]',
        'sm' => 'px-2.5 py-1 text-xs',
    ];
    $classes = ($variants[$variant] ?? $variants['neutral']) . ' ' . ($sizes[$size] ?? $sizes['sm']);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full border font-semibold whitespace-nowrap $classes"]) }}>
    {{ $slot }}
</span>
