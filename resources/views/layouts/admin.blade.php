<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? (($pageTitle ?? 'Driving School Management') . ' | ' . ($schoolSettings->school_name ?: 'Driving School Management')) }}</title>

    <link rel="icon" type="{{ $schoolSettings->faviconMimeType() }}" href="{{ $schoolSettings->faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $schoolSettings->faviconUrl() }}">
    <link rel="apple-touch-icon" href="{{ $schoolSettings->faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-[#F8FAFC] text-[#0F172A] antialiased print:bg-white">

    @php($pageTitle = match (true) {
        request()->routeIs('admin.dashboard') => 'Dashboard',
        request()->routeIs('notifications.index') => 'Notifications',
        request()->routeIs('admin.settings.*') => 'System Settings',
        request()->routeIs('admin.audit.*') => 'Audit Logs',
        request()->routeIs('admin.backups.*') => 'Backup Management',
        request()->routeIs('admin.finance.overview') => 'Financial Overview',
        request()->routeIs('admin.finance.income') => 'Income Reports',
        request()->routeIs('admin.finance.outstanding') => 'Outstanding Payments',
        request()->routeIs('admin.expenses.create') => 'Record Expense',
        request()->routeIs('admin.expenses.edit') => 'Edit Expense',
        request()->routeIs('admin.expenses.view') => 'Expense Details',
        request()->routeIs('admin.expenses.categories') => 'Expense Categories',
        request()->routeIs('admin.expenses.reports') => 'Expense Reports',
        request()->routeIs('admin.expenses.*') => 'Additional Expenses',
        request()->routeIs('admin.coaches.create') => 'Register Coach',
        request()->routeIs('admin.coaches.edit') => 'Edit Coach',
        request()->routeIs('admin.coaches.view') => 'Coach Profile',
        request()->routeIs('admin.coaches.*') => 'Coach Management',
        request()->routeIs('admin.students.create') => 'Register Student',
        request()->routeIs('admin.students.edit') => 'Edit Student',
        request()->routeIs('admin.students.view') => 'Student Profile',
        request()->routeIs('admin.students.*') => 'Student Management',
        request()->routeIs('admin.vehicles.create') => 'Add Vehicle',
        request()->routeIs('admin.vehicles.edit') => 'Edit Vehicle',
        request()->routeIs('admin.vehicles.view') => 'Vehicle Profile',
        request()->routeIs('admin.vehicles.expiry') => 'Vehicle Document Expiry',
        request()->routeIs('admin.vehicles.notifications') => 'Vehicle Alert History',
        request()->routeIs('admin.vehicles.*') => 'Vehicle Management',
        request()->routeIs('admin.vehicle-categories.create') => 'Create Vehicle Category',
        request()->routeIs('admin.vehicle-categories.edit') => 'Edit Vehicle Category',
        request()->routeIs('admin.vehicle-categories.view') => 'Vehicle Category Details',
        request()->routeIs('admin.vehicle-categories.*') => 'Vehicle Categories',
        request()->routeIs('admin.payments.create') => 'Record Payment',
        request()->routeIs('admin.payments.receipt') => 'Payment Receipt',
        request()->routeIs('admin.payments.*') => 'Payments',
        request()->routeIs('admin.training.*') => 'Training Management',
        request()->routeIs('admin.trials.create') => 'Schedule Trial',
        request()->routeIs('admin.trials.view') => 'Trial Details',
        request()->routeIs('admin.trials.*') => 'Trial Management',
        default => 'Driving School Management',
    })

    <div class="min-h-screen flex">

        {{-- Mobile Sidebar Backdrop --}}
        <div id="mobile-sidebar-backdrop"
             onclick="closeMobileSidebar()"
             class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-xs transition-opacity lg:hidden print:hidden"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#0f172a] text-white transition-transform duration-200 ease-out lg:translate-x-0 print:hidden">

            {{-- Brand Header --}}
            <div class="flex h-18 shrink-0 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                    @php($logoUrl = $schoolSettings->logoUrl())
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}"
                             alt="{{ $schoolSettings->school_name ?: 'Driving School' }}"
                             class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-1">
                    @else
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#2563EB] text-sm font-bold text-white shadow-sm">
                            {{ strtoupper(substr($schoolSettings->school_name ?: 'DS', 0, 2)) }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold tracking-tight text-white">
                            {{ $schoolSettings->school_name ?: 'Driving School' }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-400">Management System</p>
                    </div>
                </a>

                <button type="button"
                        onclick="closeMobileSidebar()"
                        aria-label="Close navigation menu"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav aria-label="Sidebar Navigation" class="scrollbar-dark flex-1 space-y-6 overflow-y-auto px-3.5 py-5">

                {{-- Overview --}}
                <div>
                    <p class="sidebar-heading">Overview</p>
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- Management --}}
                <div>
                    <p class="sidebar-heading">Management</p>
                    <div class="space-y-1">
                        @can('students.view_all')
                            <a href="{{ route('admin.students.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                                <span>Students</span>
                            </a>
                        @endcan

                        @can('vehicle-categories.view')
                            <a href="{{ route('admin.vehicle-categories.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.vehicle-categories.*') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                                <span>Vehicle Categories</span>
                            </a>
                        @endcan

                        @can('vehicles.view')
                            <a href="{{ route('admin.vehicles.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.vehicles.index', 'admin.vehicles.create', 'admin.vehicles.edit', 'admin.vehicles.view') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                                <span>Vehicles</span>
                            </a>
                            <a href="{{ route('admin.vehicles.expiry') }}"
                               class="ml-7 flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.vehicles.expiry') ? 'bg-white/10 text-white' : '' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                <span>Document Expiry</span>
                            </a>
                            <a href="{{ route('admin.vehicles.notifications') }}"
                               class="ml-7 flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.vehicles.notifications') ? 'bg-white/10 text-white' : '' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                <span>Expiry Alert History</span>
                            </a>
                        @endcan

                        @can('payments.view')
                            <a href="{{ route('admin.payments.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                </svg>
                                <span>Payments</span>
                            </a>
                        @endcan

                        @can('training.view')
                            <a href="{{ route('admin.training.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.training.*') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span>Training</span>
                            </a>
                        @endcan

                        @can('trials.view')
                            <a href="{{ route('admin.trials.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.trials.*') ? 'sidebar-active' : '' }}">
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                                <span>Trial Management</span>
                            </a>
                            <a href="{{ route('admin.trials.day') }}" class="sidebar-link pl-10 {{ request()->routeIs('admin.trials.day') ? 'sidebar-active' : '' }}"><span>Trial Day Dashboard</span></a>
                            <a href="{{ route('admin.trials.written-exams') }}" class="sidebar-link pl-10 {{ request()->routeIs('admin.trials.written-exams') ? 'sidebar-active' : '' }}"><span>Written Examinations</span></a>
                        @endcan
                    </div>
                </div>

                {{-- People --}}
                @can('coaches.view')
                    <div>
                        <p class="sidebar-heading">People</p>
                        <a href="{{ route('admin.coaches.index') }}"
                           class="sidebar-link {{ request()->routeIs('admin.coaches.*') ? 'sidebar-active' : '' }}">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span>Coaches</span>
                        </a>
                    </div>
                @endcan

                {{-- Finance --}}
                @if (auth()->user()->can('financial-reports.view') || auth()->user()->can('expenses.view'))
                    <div>
                        <p class="sidebar-heading">Finance</p>
                        <div class="space-y-1">
                            @can('financial-reports.view')
                                <a href="{{ route('admin.finance.overview') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.finance.overview') ? 'sidebar-active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                    </svg>
                                    <span>Financial Overview</span>
                                </a>
                                <a href="{{ route('admin.finance.income') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.finance.income') ? 'sidebar-active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                                    </svg>
                                    <span>Income Reports</span>
                                </a>
                                <a href="{{ route('admin.finance.outstanding') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.finance.outstanding') ? 'sidebar-active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg>
                                    <span>Outstanding Payments</span>
                                </a>
                            @endcan

                            @can('expenses.view')
                                <div class="my-2 border-t border-white/10 pt-2 space-y-1">
                                    <a href="{{ route('admin.expenses.index') }}"
                                       class="sidebar-link {{ request()->routeIs('admin.expenses.index', 'admin.expenses.create', 'admin.expenses.edit', 'admin.expenses.view') ? 'sidebar-active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>
                                        <span>Additional Expenses</span>
                                    </a>
                                    <a href="{{ route('admin.expenses.reports') }}"
                                       class="sidebar-link {{ request()->routeIs('admin.expenses.reports') ? 'sidebar-active' : '' }}">
                                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                                        </svg>
                                        <span>Expense Reports</span>
                                    </a>
                                    @can('expenses.manage_categories')
                                        <a href="{{ route('admin.expenses.categories') }}"
                                           class="sidebar-link {{ request()->routeIs('admin.expenses.categories') ? 'sidebar-active' : '' }}">
                                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                                            </svg>
                                            <span>Expense Categories</span>
                                        </a>
                                    @endcan
                                </div>
                            @endcan
                        </div>
                    </div>
                @endif

                {{-- System --}}
                @if (auth()->user()->hasRole('Owner'))
                    <div>
                        <p class="sidebar-heading">System</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.backups.index') }}" class="sidebar-link {{ request()->routeIs('admin.backups.*') ? 'sidebar-active' : '' }}">
                                <span>Backup Management</span>
                            </a>
                            @can('settings.manage')
                                <a href="{{ route('admin.settings.edit') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'sidebar-active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <span>Settings</span>
                                </a>
                            @endcan
                            @can('audit-logs.view')
                                <a href="{{ route('admin.audit.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.audit.*') ? 'sidebar-active' : '' }}">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                    </svg>
                                    <span>Audit Logs</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                @endif

            </nav>

            {{-- Sidebar Footer --}}
            <div class="shrink-0 border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-sm font-semibold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400">Owner Account</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Wrapper --}}
        <div id="admin-main-wrapper" class="flex min-w-0 flex-1 flex-col ml-0 lg:ml-64 transition-[margin] duration-200 print:ml-0">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-18 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur-sm md:px-8 print:hidden">
                <div class="flex min-w-0 items-center gap-3">
                    {{-- Mobile Drawer Toggle --}}
                    <button type="button"
                            onclick="openMobileSidebar()"
                            aria-label="Open navigation menu"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 lg:hidden cursor-pointer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="hidden min-w-0 sm:block">
                        <h2 class="truncate text-base font-bold text-slate-900">{{ $pageTitle }}</h2>
                        <p class="truncate text-xs text-slate-500">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#2563EB]">Dashboard</a>
                            <span class="mx-1 text-slate-300">/</span>
                            <span>{{ $pageTitle }}</span>
                        </p>
                    </div>
                </div>

                {{-- Global Search --}}
                <div class="flex flex-1 justify-center px-2">
                    @livewire('admin.global-search')
                </div>

                {{-- Right Controls --}}
                <div class="flex shrink-0 items-center gap-3">
                    <span class="hidden text-xs font-medium text-slate-500 xl:inline">
                        {{ now()->format(config('school.date_format', 'd M Y')) }}
                    </span>

                    <a href="{{ route('notifications.index') }}"
                       aria-label="Notifications"
                       class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-[#172554]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        @if($unreadNotificationCount)
                            <span class="absolute -right-1.5 -top-1.5 min-w-5 rounded-full bg-red-600 px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-white ring-2 ring-white">
                                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                            </span>
                        @endif
                    </a>

                    {{-- User Profile Dropdown --}}
                    <div class="relative">
                        <button type="button"
                                onclick="toggleUserMenu()"
                                aria-label="Account menu"
                                class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1.5 pl-2 pr-3 text-left transition hover:border-slate-300 hover:bg-slate-50 cursor-pointer">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#172554] text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden text-xs md:block">
                                <span class="block font-semibold text-slate-900 leading-tight">{{ auth()->user()->name }}</span>
                                <span class="block text-[10px] text-slate-500">Owner</span>
                            </span>
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="admin-user-menu"
                             class="absolute right-0 top-full z-40 mt-2 hidden w-52 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl">
                            <div class="border-b border-slate-100 px-3 py-2">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                            </div>
                            @can('settings.manage')
                                <a href="{{ route('admin.settings.edit') }}" class="mt-1 flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    System Settings
                                </a>
                            @endcan
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Notifications
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 md:p-8 print:p-0">
                {{ $slot }}
                @yield('content')
            </main>

        </div>
    </div>

    <x-ui.toast />

    @livewireScripts

    <script>
        function openMobileSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (sidebar) sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }

        function toggleUserMenu() {
            const menu = document.getElementById('admin-user-menu');
            if (menu) menu.classList.toggle('hidden');
        }

        document.addEventListener('click', (event) => {
            const menu = document.getElementById('admin-user-menu');
            if (!menu || menu.classList.contains('hidden')) return;
            if (!event.target.closest('#admin-user-menu') && !event.target.closest('[aria-label="Account menu"]')) {
                menu.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileSidebar();
                document.getElementById('admin-user-menu')?.classList.add('hidden');
            }
        });
    </script>

</body>
</html>
