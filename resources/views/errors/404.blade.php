@php
    try {
        $schoolSettings = \App\Models\SystemSetting::current();
        $schoolName = $schoolSettings->school_name ?: config('app.name', 'Driving School');
        $logoUrl = $schoolSettings->logoUrl();
        $faviconUrl = $schoolSettings->faviconUrl();
        $faviconMime = $schoolSettings->faviconMimeType();
    } catch (\Throwable) {
        $schoolName = config('app.name', 'Driving School');
        $logoUrl = null;
        $faviconUrl = asset('favicon.ico');
        $faviconMime = 'image/x-icon';
    }

    $dashboardRoute = null;
    if (auth()->check() && auth()->user()->hasRole('Owner') && \Illuminate\Support\Facades\Route::has('admin.dashboard')) {
        $dashboardRoute = 'admin.dashboard';
    } elseif (auth()->check() && auth()->user()->hasRole('Coach') && \Illuminate\Support\Facades\Route::has('coach.dashboard')) {
        $dashboardRoute = 'coach.dashboard';
    }
    $dashboardUrl = $dashboardRoute ? route($dashboardRoute) : route('login');

    $safePreviousUrl = null;
    $referer = request()->headers->get('referer');
    if (is_string($referer) && $referer !== '') {
        $parts = parse_url($referer);
        $origin = isset($parts['scheme'], $parts['host'])
            ? $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '')
            : null;
        $sameOrigin = $origin !== null && hash_equals(request()->getSchemeAndHttpHost(), $origin);
        $refererPath = $parts['path'] ?? '/';
        $currentPath = request()->getPathInfo();

        if ($sameOrigin && $refererPath !== $currentPath) {
            try {
                app('router')->getRoutes()->match(\Illuminate\Http\Request::create($referer, 'GET'));
                $safePreviousUrl = $referer;
            } catch (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                // Unknown and unsupported referrer routes fall back to a dashboard.
            } catch (\Throwable) {
                // A malformed referrer is never used as a navigation target.
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f8ff">
    <title>Page not found | {{ $schoolName }}</title>
    <link rel="icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}">
    @vite(['resources/css/app.css'])
    <style>
        @keyframes road-drift { from { transform: translateX(-7px); } to { transform: translateX(7px); } }
        @keyframes car-bob { from { transform: translateY(0); } to { transform: translateY(-3px); } }
        .road-dashes { animation: road-drift 3.5s ease-in-out infinite alternate; }
        .road-car { animation: car-bob 1.8s ease-in-out infinite alternate; }
        @media (prefers-reduced-motion: reduce) { .road-dashes, .road-car { animation: none; } }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-[#f4f8ff] font-sans text-slate-800 antialiased">
    <main class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-5 py-6 sm:px-8 lg:px-12">
        <header class="flex items-center gap-3" aria-label="{{ $schoolName }}">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $schoolName }}" class="h-11 max-w-40 object-contain">
            @else
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#172554] text-sm font-bold tracking-wide text-white shadow-sm">{{ strtoupper(substr($schoolName, 0, 2)) }}</span>
                <span class="max-w-52 truncate text-sm font-bold tracking-tight text-[#172554]">{{ $schoolName }}</span>
            @endif
        </header>

        <section class="grid flex-1 items-center gap-10 py-12 lg:grid-cols-[1fr_1fr] lg:gap-8 lg:py-16">
            <div class="order-2 mx-auto w-full max-w-xl text-center lg:order-1 lg:mx-0 lg:text-left">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3.5 py-1.5 text-[11px] font-bold tracking-[0.16em] text-blue-700 shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span> 404 ERROR
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-[#172554] sm:text-5xl lg:text-[3.35rem]">Oops! You've Taken a Wrong Turn.</h1>
                <p class="mx-auto mt-5 max-w-lg text-base leading-7 text-slate-600 lg:mx-0 sm:text-lg">The page you're looking for seems to have taken a different route. Let's get you back on track.</p>
                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                    <a href="{{ $dashboardUrl }}" class="inline-flex min-h-12 items-center justify-center gap-2.5 rounded-xl bg-[#172554] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#1e3a8a] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75v9a.75.75 0 0 1-.75.75h-5.25v-6h-4.5v6H4.5a.75.75 0 0 1-.75-.75v-9Z"/></svg>
                        Back to Dashboard
                    </a>
                    <a href="{{ $dashboardUrl }}" @if($safePreviousUrl) onclick="if (history.length > 1 && document.referrer === @js($safePreviousUrl)) { history.back(); return false; }" @endif class="inline-flex min-h-12 items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                        Go Back
                    </a>
                </div>
            </div>

            <div class="order-1 mx-auto w-full max-w-xl lg:order-2" aria-hidden="true">
                <div class="relative mx-auto flex aspect-[1.18/1] w-full max-w-[520px] items-center justify-center overflow-hidden rounded-[2rem] border border-blue-100 bg-white shadow-[0_28px_80px_-42px_rgba(23,37,84,.35)]">
                    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_40%,#eff6ff_0%,#ffffff_68%)]"></div>
                    <span class="absolute top-[5%] select-none text-[clamp(8rem,28vw,13rem)] font-extrabold leading-none tracking-[-0.1em] text-blue-100/80">404</span>
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 520 440" fill="none" preserveAspectRatio="xMidYMid meet">
                        <g fill="#dbeafe" opacity=".8"><ellipse cx="92" cy="90" rx="34" ry="12"/><ellipse cx="112" cy="86" rx="21" ry="18"/><ellipse cx="132" cy="91" rx="25" ry="11"/><ellipse cx="395" cy="68" rx="27" ry="10"/><ellipse cx="413" cy="64" rx="17" ry="14"/><ellipse cx="431" cy="69" rx="20" ry="9"/></g>
                        <g fill="#bfdbfe"><circle cx="68" cy="148" r="3"/><circle cx="456" cy="178" r="4"/><circle cx="434" cy="280" r="3"/></g>
                        <g fill="#93c5fd"><path d="M65 338h30v6H65z"/><path d="M72 304h16v35H72z"/><path d="M75 299c-18 0-21 22-13 28 8 7 22 4 25-5 4-10-2-23-12-23Z"/><path d="M435 366h29v6h-29z"/><path d="M441 331h16v35h-16z"/><path d="M444 326c-17 0-20 21-12 28 7 6 21 4 24-6 4-9-2-22-12-22Z"/></g>
                        <path d="M316 462c-8-66-159-80-162-151-3-66 166-41 188-105 14-41-20-75-81-105" stroke="#dbeafe" stroke-width="118" stroke-linecap="round"/>
                        <path d="M316 462c-8-66-159-80-162-151-3-66 166-41 188-105 14-41-20-75-81-105" stroke="#172554" stroke-width="92" stroke-linecap="round"/>
                        <path d="M316 462c-8-66-159-80-162-151-3-66 166-41 188-105 14-41-20-75-81-105" stroke="#bfdbfe" stroke-width="4" stroke-linecap="round" stroke-dasharray="12 16" class="lane-dashes"/>
                        <g class="road-car" style="filter:drop-shadow(0 7px 6px #0f172a44)">
                            <g class="car-shell"><path d="M126 277h-6a4 4 0 0 1-4-4v-7a5 5 0 0 1 4-5l9-2 11-12a8 8 0 0 1 6-3h21a9 9 0 0 1 7 4l9 11 9 2a6 6 0 0 1 5 6v6a4 4 0 0 1-4 4h-6" fill="#2563eb" stroke="white" stroke-width="2.5"/><path d="m136 257 9-10a3 3 0 0 1 2-1h9v11h-20Zm24 0v-11h8a3 3 0 0 1 2 1l8 10h-18Z" fill="#dbeafe"/><circle cx="133" cy="278" r="7" fill="#172554" stroke="white" stroke-width="3"/><circle cx="179" cy="278" r="7" fill="#172554" stroke="white" stroke-width="3"/><path d="M119 266h7m60 0h7" stroke="#fde68a" stroke-width="3" stroke-linecap="round"/></g>
                        </g>
                        <g transform="translate(348 111)"><path d="M0 0v84" stroke="#64748b" stroke-width="5"/><path d="M0 4h64L52 28l12 24H0V4Z" fill="white" stroke="#2563eb" stroke-width="3" stroke-linejoin="round"/><text x="9" y="24" fill="#172554" font-size="11" font-family="sans-serif" font-weight="700">SLOW</text><text x="9" y="40" fill="#172554" font-size="9" font-family="sans-serif">SCHOOL</text></g>
                        <g class="location-pin"><path d="M420 250c0 19-23 39-23 39s-23-20-23-39a23 23 0 1 1 46 0Z" fill="white" stroke="#2563eb" stroke-width="4"/><circle cx="397" cy="249" r="7" fill="#2563eb"/></g>
                        <circle cx="410" cy="340" r="22" fill="white" stroke="#dbeafe" stroke-width="5"/><path d="M410 328v13l8 5" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="absolute bottom-4 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full border border-blue-100 bg-white/95 px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-blue-700 shadow-sm">LESSON ROUTE: DETOUR</span>
                </div>
            </div>        </section>

        <footer class="border-t border-blue-100/80 py-5 text-center text-xs font-medium tracking-wide text-slate-500">Drive Safe. Stay on Track.</footer>
    </main>
</body>
</html>

