<div class="space-y-6">
    <x-ui.page-header
        title="Financial Overview"
        description="Course plan balances and actual recorded receipts, in LKR."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Financial Overview'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.finance.income') }}" class="saas-btn-primary">Income Reports</a>
            <a href="{{ route('admin.finance.outstanding') }}" class="saas-btn-secondary">Outstanding Payments</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-ui.kpi-card label="Total Course Fees" :value="\App\Support\Lkr::format($totalFees)" tone="navy" />
        <x-ui.kpi-card label="Total Payments Received" :value="\App\Support\Lkr::format($received)" tone="success" />
        <x-ui.kpi-card label="Total Outstanding Balance" :value="\App\Support\Lkr::format($outstanding)" tone="warning" />
        <x-ui.kpi-card label="Fully Paid Students" :value="number_format((int) $fullyPaidCount)" tone="success" />
        <x-ui.kpi-card label="Partially Paid Students" :value="number_format((int) $partiallyPaidCount)" tone="blue" />
        <x-ui.kpi-card label="Students with Pending Payments" :value="number_format((int) $pendingCount)" tone="neutral" />
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <section class="saas-card p-5 sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Daily Income Trend</h2>
            <p class="mt-0.5 text-xs text-slate-500">Last 14 days &middot; actual receipt dates</p>
            <div class="mt-5 flex h-48 items-end gap-2 border-b border-slate-200 px-1 pb-1">
                @foreach($dailyTrend as $day)
                    <div class="group relative flex h-full min-w-0 flex-1 flex-col items-center justify-end text-center">
                        <span class="pointer-events-none mb-1 hidden rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-semibold text-white group-hover:block whitespace-nowrap">
                            {{ \App\Support\Lkr::format($day['income']) }}
                        </span>
                        <div title="{{ $day['label'] }}: {{ \App\Support\Lkr::format($day['income']) }}" class="w-full max-w-8 rounded-t-md bg-[#2563EB] transition group-hover:bg-[#172554]" style="height: {{ max(3, ($day['income'] / $maxDailyIncome) * 85) }}%"></div>
                        <span class="mt-2 truncate text-[10px] text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="saas-card p-5 sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Monthly Income Trend</h2>
            <p class="mt-0.5 text-xs text-slate-500">Last 12 months &middot; actual receipt dates</p>
            <div class="mt-5 flex h-48 items-end gap-2 border-b border-slate-200 px-1 pb-1">
                @foreach($monthlyTrend as $month)
                    <div class="group relative flex h-full min-w-0 flex-1 flex-col items-center justify-end text-center">
                        <span class="pointer-events-none mb-1 hidden rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-semibold text-white group-hover:block whitespace-nowrap">
                            {{ \App\Support\Lkr::format($month['income']) }}
                        </span>
                        <div title="{{ $month['label'] }}: {{ \App\Support\Lkr::format($month['income']) }}" class="w-full max-w-8 rounded-t-md bg-[#172554] transition group-hover:bg-[#2563EB]" style="height: {{ max(3, ($month['income'] / $maxMonthlyIncome) * 85) }}%"></div>
                        <span class="mt-2 truncate text-[10px] text-slate-500">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="saas-card p-5 sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Payment Method Distribution</h2>
            <p class="mt-0.5 text-xs text-slate-500">Recorded transactions only</p>
            <div class="mt-5 space-y-4">
                @forelse($methodBreakdown as $method)
                    <div>
                        <div class="mb-1.5 flex justify-between gap-3 text-sm">
                            <span class="font-semibold text-slate-700">{{ str($method->payment_method)->replace('_', ' ')->title() }} <span class="text-xs font-normal text-slate-400">({{ $method->transactions }})</span></span>
                            <span class="font-bold tabular-nums text-slate-900">{{ \App\Support\Lkr::format($method->income) }}</span>
                        </div>
                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ min(100, ((float)$method->income / $methodTotal) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No payment transactions recorded.</p>
                @endforelse
            </div>
        </section>

        <section class="saas-card p-5 sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Received vs Outstanding</h2>
            <p class="mt-0.5 text-xs text-slate-500">Recorded receipts compared with unpaid balances</p>
            <div class="mt-6 space-y-5">
                <div>
                    <div class="mb-1.5 flex justify-between text-sm">
                        <span class="font-medium text-slate-700">Received</span>
                        <strong class="tabular-nums text-emerald-700">{{ \App\Support\Lkr::format($received) }}</strong>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ min(100, ((float)$received / $paidVsOutstandingMax) * 100) }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex justify-between text-sm">
                        <span class="font-medium text-slate-700">Outstanding</span>
                        <strong class="tabular-nums text-amber-700">{{ \App\Support\Lkr::format($outstanding) }}</strong>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-amber-500" style="width: {{ min(100, ((float)$outstanding / $paidVsOutstandingMax) * 100) }}%"></div>
                    </div>
                </div>
            </div>
            <p class="mt-5 text-xs text-slate-400">Income is calculated from receipt transactions. Planned installments and unpaid fees are excluded.</p>
        </section>
    </div>

    <section class="saas-card overflow-hidden">
        <div class="saas-card-header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Recent Payment Transactions</h2>
                <p class="mt-0.5 text-xs text-slate-500">Latest actual receipts</p>
            </div>
            <a href="{{ route('admin.finance.income') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">All reports &rarr;</a>
        </div>
        <div class="saas-table-wrap">
            <table class="saas-table min-w-[700px]">
                <thead>
                    <tr>
                        <th class="saas-th">Receipt</th>
                        <th class="saas-th">Payment date</th>
                        <th class="saas-th">Student</th>
                        <th class="saas-th">Method</th>
                        <th class="saas-th text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentPayments as $payment)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="saas-td font-mono text-xs font-bold text-[#172554]">{{ $payment->receipt_number }}</td>
                            <td class="saas-td">{{ $payment->payment_date->format(config('school.date_format', 'd M Y')) }}</td>
                            <td class="saas-td">
                                <p class="font-semibold text-slate-900">{{ $payment->student->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $payment->student->student_number }}</p>
                            </td>
                            <td class="saas-td">
                                <x-ui.badge variant="blue" size="xs">{{ str($payment->payment_method)->replace('_', ' ')->title() }}</x-ui.badge>
                            </td>
                            <td class="saas-td text-right font-bold tabular-nums text-slate-900">{{ \App\Support\Lkr::format($payment->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">No payment transactions have been recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
