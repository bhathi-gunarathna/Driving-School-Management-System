<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Coach Portal') | {{ $schoolSettings->school_name ?: 'Driving School' }}</title>

    <link rel="icon" type="{{ $schoolSettings->faviconMimeType() }}" href="{{ $schoolSettings->faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $schoolSettings->faviconUrl() }}">
    <link rel="apple-touch-icon" href="{{ $schoolSettings->faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] antialiased">

    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#0f172a] text-white shadow-sm">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3 min-w-0">
                @php($logoUrl = $schoolSettings->logoUrl())
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}"
                         alt="{{ $schoolSettings->school_name ?: 'Driving School' }}"
                         class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-1">
                @else
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#2563EB] text-sm font-bold text-white">
                        {{ strtoupper(substr($schoolSettings->school_name ?: 'DS', 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="truncate text-sm font-bold tracking-tight text-white sm:text-base">
                        {{ $schoolSettings->school_name ?: 'Driving School' }}
                    </h1>
                    <a href="{{ route('coach.dashboard') }}" class="text-[11px] font-medium text-slate-300 hover:text-white">
                        Coach Training Portal
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('notifications.index') }}"
                   aria-label="Notifications"
                   class="relative inline-flex items-center gap-1.5 rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/15 sm:text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    <span class="hidden sm:inline">Notifications</span>
                    @if($unreadNotificationCount)
                        <span class="rounded-full bg-red-500 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-white/15 hover:text-white sm:text-sm cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Touch-friendly Portal Navigation --}}
        <nav aria-label="Coach Portal Navigation" class="border-t border-white/10 bg-[#172554]/80">
            <div class="mx-auto flex max-w-6xl items-center gap-1.5 overflow-x-auto px-4 py-2 sm:px-6">
                <a href="{{ route('coach.dashboard') }}"
                   class="whitespace-nowrap rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('coach.dashboard') ? 'bg-[#2563EB] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    Dashboard
                </a>
                @can('training.view_assigned')
                    <a href="{{ route('coach.training.index') }}"
                       class="whitespace-nowrap rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('coach.training.*') ? 'bg-[#2563EB] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        Students
                    </a>
                @endcan
                @can('trials.view_assigned')
                    <a href="{{ route('coach.trials.index') }}"
                       class="whitespace-nowrap rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('coach.trials.*') ? 'bg-[#2563EB] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        Trials
                    </a>
                @endcan
            </div>
        </nav>
    </header>

    <nav aria-label="Breadcrumb" class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-1.5 px-4 py-2.5 text-xs font-medium text-slate-500 sm:px-6">
            <a href="{{ route('coach.dashboard') }}" class="hover:text-[#172554]">Dashboard</a>
            <span class="text-slate-300">/</span>
            <span class="font-semibold text-slate-700">
                {{ request()->routeIs('notifications.index') ? 'Notifications' : (request()->routeIs('coach.trials.*') ? 'Trials' : (request()->routeIs('coach.training.*') ? 'Training' : 'Dashboard')) }}
            </span>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl p-4 sm:p-6">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <x-ui.toast />

    @livewireScripts

</body>
</html>
