<div class="space-y-6">
    {{-- Page Header & Quick Actions --}}
    <x-ui.page-header
        title="Dashboard Overview"
        description="Real-time school operations, financials, and upcoming schedules."
    >
        <x-slot:actions>
            @can('students.create')
                <a href="{{ route('admin.students.create') }}" class="saas-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Register Student</span>
                </a>
            @endcan
            @can('payments.manage')
                <a href="{{ route('admin.payments.index') }}" class="saas-btn-secondary">
                    <svg class="h-4 w-4 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <span>Record Payment</span>
                </a>
            @endcan
            @can('trials.manage')
                <a href="{{ route('admin.trials.create') }}" class="saas-btn-secondary">
                    <span>Schedule Trial</span>
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Top Operational KPIs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        <x-ui.kpi-card label="Total Students" :value="number_format($totalStudents)" tone="navy" :href="auth()->user()->can('students.view_all') ? route('admin.students.index') : null">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
            </x-slot:icon>
        </x-ui.kpi-card>

        <x-ui.kpi-card label="Active Students" :value="number_format($activeStudents)" tone="success">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </x-slot:icon>
        </x-ui.kpi-card>

        <x-ui.kpi-card label="Active Coaches" :value="number_format($activeCoaches)" tone="blue" :href="auth()->user()->can('coaches.view') ? route('admin.coaches.index') : null">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
            </x-slot:icon>
        </x-ui.kpi-card>

        <x-ui.kpi-card label="Active Categories" :value="number_format($activeCategories)" tone="info" :href="auth()->user()->can('vehicle-categories.view') ? route('admin.vehicle-categories.index') : null">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /></svg>
            </x-slot:icon>
        </x-ui.kpi-card>

        <x-ui.kpi-card label="Upcoming Trials" :value="number_format($upcomingTrialCount)" :subtitle="$todayTrainingCount . ' training sessions today'" tone="warning" :href="auth()->user()->can('trials.view') ? route('admin.trials.index') : null">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
            </x-slot:icon>
        </x-ui.kpi-card>
    </div>

    {{-- Vehicle Document Alerts --}}
    @if($vehicleAlertsVisible)
        <section class="saas-card overflow-hidden border-amber-200/80">
            <div class="saas-card-header bg-amber-50/50">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Vehicle Document Alerts</h2>
                        @if($vehicleSummary['expired_documents'] > 0)
                            <x-ui.badge variant="danger" size="xs">{{ $vehicleSummary['expired_documents'] }} Expired</x-ui.badge>
                        @endif
                    </div>
                    <p class="mt-0.5 text-xs text-slate-500">Current insurance and revenue license dates for active and maintenance vehicles.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.vehicles.expiry') }}" class="saas-btn-accent text-xs px-3.5 py-2">Manage Expiry</a>
                    <a href="{{ route('admin.vehicles.notifications') }}" class="saas-btn-secondary text-xs px-3.5 py-2">Notification History</a>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">
                    @foreach([
                        ['Total Active Vehicles', $vehicleSummary['active_vehicles'], 'text-[#172554]'],
                        ['Documents Expiring Soon', $vehicleSummary['expiring_soon'], 'text-amber-700'],
                        ['Expired Documents', $vehicleSummary['expired_documents'], 'text-red-700'],
                        ['Insurance Expiring', $vehicleSummary['insurance_expiring'], 'text-amber-700'],
                        ['Revenue Licenses Expiring', $vehicleSummary['licenses_expiring'], 'text-amber-700'],
                    ] as [$label, $value, $color])
                        <article class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5">
                            <p class="text-[11px] font-semibold text-slate-500">{{ $label }}</p>
                            <p class="mt-1.5 text-2xl font-bold tabular-nums {{ $color }}">{{ number_format($value) }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-2.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Upcoming and Expired Documents</h3>
                        <span class="text-xs text-slate-500">Through {{ $vehicleThroughLabel }}</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($vehicleAlerts as $alert)
                            <a href="{{ route('admin.vehicles.view', $alert->vehicle_id) }}" class="flex flex-col gap-2 px-4 py-3 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900">{{ $alert->registration_number }}</p>
                                    <p class="text-xs text-slate-500">{{ $alert->document_type === 'revenue_license' ? 'Revenue License' : 'Insurance' }} &middot; Expires {{ \Illuminate\Support\Carbon::parse($alert->expiry_date)->format(config('school.date_format', 'd M Y')) }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($alert->days_remaining < 0)
                                        <x-ui.badge variant="danger" size="xs">{{ abs($alert->days_remaining) }} {{ abs($alert->days_remaining) === 1 ? 'day' : 'days' }} overdue</x-ui.badge>
                                        <x-ui.badge variant="danger" size="xs">Expired</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="warning" size="xs">{{ $alert->days_remaining === 0 ? 'Due today' : $alert->days_remaining.' days remaining' }}</x-ui.badge>
                                        <x-ui.badge variant="warning" size="xs">Expiring</x-ui.badge>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <p class="px-4 py-8 text-center text-sm text-slate-500">No expired documents or documents expiring in the next 30 days.</p>
                        @endforelse
                    </div>
                    @if($vehicleAlerts->isNotEmpty())
                        <div class="border-t border-slate-100 bg-slate-50/40 px-4 py-2.5 text-right">
                            <a href="{{ route('admin.vehicles.expiry') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View all vehicle documents &rarr;</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Financial Snapshot --}}
    @if($financeVisible)
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header bg-slate-50/60">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Financial Snapshot</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Received values use actual receipts; balances use payment plans.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.finance.overview') }}" class="saas-btn-primary text-xs px-3.5 py-2">Financial Overview</a>
                    <a href="{{ route('admin.finance.income') }}" class="saas-btn-secondary text-xs px-3.5 py-2">Income Reports</a>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Today's Income</p>
                        <p class="mt-1.5 text-xl font-bold tabular-nums text-[#172554]">{{ \App\Support\Lkr::format($todayIncome) }}</p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Monthly Income</p>
                        <p class="mt-1.5 text-xl font-bold tabular-nums text-[#2563EB]">{{ \App\Support\Lkr::format($monthlyIncome) }}</p>
                    </article>
                    <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/30 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Payments Received</p>
                        <p class="mt-1.5 text-xl font-bold tabular-nums text-emerald-700">{{ \App\Support\Lkr::format($receivedTotal) }}</p>
                    </article>
                    <article class="rounded-xl border border-amber-200/70 bg-amber-50/30 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Outstanding Balance</p>
                        <p class="mt-1.5 text-xl font-bold tabular-nums text-amber-700">{{ \App\Support\Lkr::format($outstandingTotal) }}</p>
                    </article>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                    {{-- Recent Payment Transactions --}}
                    <div class="rounded-xl border border-slate-200 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-900">Recent Payment Transactions</h3>
                            <a href="{{ route('admin.finance.income') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View all &rarr;</a>
                        </div>
                        <div class="mt-3 divide-y divide-slate-100">
                            @forelse($recentPayments as $payment)
                                <a href="{{ route('admin.payments.receipt', $payment) }}" class="flex items-center justify-between gap-3 py-3 text-sm transition hover:bg-slate-50/80 -mx-2 px-2 rounded-lg">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $payment->student->full_name }}</p>
                                        <p class="text-xs text-slate-500">{{ $payment->receipt_number }} &middot; {{ $payment->payment_date->format(config('school.date_format', 'd M Y')) }}</p>
                                    </div>
                                    <strong class="shrink-0 tabular-nums text-[#172554]">{{ \App\Support\Lkr::format($payment->amount) }}</strong>
                                </a>
                            @empty
                                <p class="py-6 text-center text-sm text-slate-500">No payment transactions recorded.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- 7-Day Income Trend --}}
                    <div class="rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">7-Day Income Trend</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Daily collections by actual receipt date</p>
                        </div>
                        <div class="mt-6 flex h-44 items-end gap-2.5 border-b border-slate-200 pb-1">
                            @foreach($dailyIncome as $day)
                                <div class="group relative flex h-full min-w-0 flex-1 flex-col items-center justify-end text-center">
                                    <span class="pointer-events-none mb-1 hidden rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-semibold text-white group-hover:block whitespace-nowrap">
                                        {{ \App\Support\Lkr::format($day['income']) }}
                                    </span>
                                    <div title="{{ $day['date'] }} · {{ \App\Support\Lkr::format($day['income']) }}"
                                         class="w-full max-w-9 rounded-t-lg bg-[#2563EB] transition-all duration-200 group-hover:bg-[#172554]"
                                         style="height: {{ max(4, ($day['income'] / $maxDailyIncome) * 85) }}%"></div>
                                    <span class="mt-2 text-[11px] font-medium text-slate-500">{{ $day['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Expense Summary --}}
    @if($expensesVisible)
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header bg-slate-50/60">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Expense Summary</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Additional operating expenses, kept separate from student payment totals.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.expenses.index') }}" class="saas-btn-primary text-xs px-3.5 py-2">Manage Expenses</a>
                    <a href="{{ route('admin.expenses.reports') }}" class="saas-btn-secondary text-xs px-3.5 py-2">Expense Reports</a>
                </div>
            </div>
            <div class="p-5 sm:p-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach([
                    ["Today's Expenses", $expenseSummary['today']],
                    ["This Month's Expenses", $expenseSummary['month']],
                    ["This Year's Expenses", $expenseSummary['year']],
                    ['Total Expenses', $expenseSummary['total']],
                    ['Vehicle-related Expenses', $expenseSummary['vehicle']],
                    ['Petty Cash Expenses', $expenseSummary['petty_cash']],
                ] as [$label, $value])
                    <article class="rounded-xl border border-slate-200 bg-slate-50/40 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                        <p class="mt-1.5 text-lg font-bold tabular-nums text-slate-900">{{ \App\Support\Lkr::format($value) }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Operational Activity & Category Breakdown --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        {{-- Recent Student Registrations --}}
        <section class="saas-card p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Recent Registrations</h2>
                @can('students.view_all')
                    <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View all</a>
                @endcan
            </div>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse($recentStudents as $student)
                    <a href="{{ route('admin.students.view', $student) }}" class="flex items-center justify-between gap-2 py-3 text-sm transition hover:bg-slate-50 -mx-2 px-2 rounded-lg">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $student->full_name }}</p>
                            <p class="text-xs font-mono text-slate-500">{{ $student->student_number }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-500">{{ $student->created_at->format(config('school.date_format', 'd M Y')) }}</span>
                    </a>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">No student registrations yet.</p>
                @endforelse
            </div>
        </section>

        {{-- Upcoming Trials --}}
        <section class="saas-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Upcoming Trials</h2>
                    <p class="text-xs text-slate-500">Next scheduled examinations</p>
                </div>
                @can('trials.view')
                    <a href="{{ route('admin.trials.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View trials</a>
                @endcan
            </div>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse($upcomingTrials as $trial)
                    <a href="{{ route('admin.trials.view', $trial) }}" class="flex items-center justify-between gap-3 py-3 transition hover:bg-slate-50 -mx-2 px-2 rounded-lg">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $trial->trial_number }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $trial->trial_date->format(config('school.date_format', 'd M Y')) }} &middot; {{ $trial->location ?: 'Location not set' }}</p>
                        </div>
                        <x-ui.badge variant="navy" size="xs">{{ $trial->participants_count }} students</x-ui.badge>
                    </a>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">No upcoming trials.</p>
                @endforelse
            </div>
        </section>

        {{-- Enrollments by Vehicle Category --}}
        <section class="saas-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Enrollments by Category</h2>
                    <p class="text-xs text-slate-500">Active vehicle category distribution</p>
                </div>
            </div>
            @php($maxCatStudents = max(1, (int) $categoryBreakdown->max('students_count')))
            <div class="mt-4 space-y-3">
                @forelse($categoryBreakdown as $category)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-700">{{ $category->category_name }}</span>
                            <span class="font-bold tabular-nums text-slate-900">{{ $category->students_count }}</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ ($category->students_count / $maxCatStudents) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">No vehicle categories configured.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Quick Access --}}
    <section class="saas-card p-5 sm:p-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Quick Access</h2>
        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">
            @can('students.view_all')
                <a href="{{ route('admin.students.index') }}" class="group rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#172554]/10 text-[#172554] transition group-hover:bg-[#2563EB] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" /></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-slate-900">Manage Students</span>
                    <span class="mt-1 block text-xs text-slate-500">Enrollments, documents, and profiles.</span>
                </a>
            @endcan

            @can('coaches.view')
                <a href="{{ route('admin.coaches.index') }}" class="group rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#172554]/10 text-[#172554] transition group-hover:bg-[#2563EB] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-slate-900">Manage Coaches</span>
                    <span class="mt-1 block text-xs text-slate-500">Instructor accounts and assignments.</span>
                </a>
            @endcan

            @can('training.view')
                <a href="{{ route('admin.training.index') }}" class="group rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#172554]/10 text-[#172554] transition group-hover:bg-[#2563EB] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-slate-900">Training Management</span>
                    <span class="mt-1 block text-xs text-slate-500">Practical hours and coach progress.</span>
                </a>
            @endcan

            @can('trials.view')
                <a href="{{ route('admin.trials.index') }}" class="group rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#172554]/10 text-[#172554] transition group-hover:bg-[#2563EB] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-slate-900">Trial Management</span>
                    <span class="mt-1 block text-xs text-slate-500">Examinations, participants, and results.</span>
                </a>
            @endcan

            @can('vehicles.view')
                <a href="{{ route('admin.vehicles.index') }}" class="group rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 text-blue-700 transition group-hover:bg-[#2563EB] group-hover:text-white" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 11 1.3-4.2A2.5 2.5 0 0 1 8.7 5h6.6a2.5 2.5 0 0 1 2.4 1.8L19 11m-14 0h14a2 2 0 0 1 2 2v4h-2m-14 0H3v-4a2 2 0 0 1 2-2Zm2 6h10M7 17.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm13 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                        </svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-slate-900">Vehicle Management</span>
                    <span class="mt-1 block text-xs font-normal leading-5 text-slate-500">Manage school vehicles, vehicle details, insurance and revenue license documents.</span>
                </a>
            @endcan
        </div>
    </section>
</div>
