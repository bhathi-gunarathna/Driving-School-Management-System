@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        @if (!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500">
                @foreach ($breadcrumbs as $crumb)
                    @if (!$loop->first)
                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    @endif
                    @if (!empty($crumb['url']) && !$loop->last)
                        <a href="{{ $crumb['url'] }}" class="transition hover:text-[#172554]">{{ $crumb['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-slate-700 font-semibold' : '' }}">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[26px]">{{ $title }}</h1>

        @if ($description)
            <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>

    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>
