@props([
    'label',
    'value',
    'subtitle' => null,
    'tone' => 'navy',
    'href' => null,
])

@php
    $tones = [
        'navy'    => 'bg-[#172554]/8 text-[#172554]',
        'blue'    => 'bg-blue-50 text-blue-600',
        'success' => 'bg-emerald-50 text-emerald-600',
        'warning' => 'bg-amber-50 text-amber-600',
        'danger'  => 'bg-red-50 text-red-600',
        'info'    => 'bg-sky-50 text-sky-600',
    ];
    $iconBg = $tones[$tone] ?? $tones['navy'];
    $tag = $href ? 'a' : 'article';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'saas-card p-5 transition duration-150 ' . ($href ? 'block hover:border-blue-200 hover:shadow-sm' : '')]) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight tabular-nums text-slate-900">{{ $value }}</p>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}" aria-hidden="true">
                {{ $icon }}
            </div>
        @endif
    </div>
</{{ $tag }}>
