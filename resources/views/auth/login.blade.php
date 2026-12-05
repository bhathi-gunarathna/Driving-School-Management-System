@php
    try {
        $schoolSettings = \App\Models\SystemSetting::current();
    } catch (\Throwable) {
        $schoolSettings = new \App\Models\SystemSetting();
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | {{ $schoolSettings->school_name ?: 'Driving School Management' }}</title>

    <link rel="icon" type="{{ $schoolSettings->faviconMimeType() }}" href="{{ $schoolSettings->faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $schoolSettings->faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] antialiased flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            @php($loginLogoUrl = $schoolSettings->logoUrl())
            @if ($loginLogoUrl)
                <img src="{{ $loginLogoUrl }}" alt="{{ $schoolSettings->school_name ?: 'Driving School' }}" class="mx-auto mb-4 h-14 max-w-44 object-contain">
            @else
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#172554] text-lg font-bold text-white shadow-sm">
                    {{ strtoupper(substr($schoolSettings->school_name ?: 'DS', 0, 2)) }}
                </div>
            @endif
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">
                {{ $schoolSettings->school_name ?: 'Driving School' }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Sign in to your Management System
            </p>
        </div>

        <div class="saas-card p-6 sm:p-8">
            @if (session('error'))
                <div role="alert" class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('status'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="login-email" class="saas-label">Email Address</label>
                    <input
                        id="login-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="saas-input"
                        placeholder="you@drivingschool.lk"
                    >
                    @error('email')
                        <p class="saas-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="login-password" class="saas-label">Password</label>
                    <input
                        id="login-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="saas-input"
                        placeholder="Enter your password"
                    >
                    @error('password')
                        <p class="saas-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                        <span>Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="font-medium text-[#2563EB] hover:underline">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="saas-btn-primary w-full py-3">
                    Sign In
                </button>
            </form>
        </div>
    </div>

</body>
</html>
