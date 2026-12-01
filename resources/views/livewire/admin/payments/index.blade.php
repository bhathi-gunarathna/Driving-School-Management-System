<div class="space-y-6">
    <x-ui.page-header
        title="Payments"
        description="Recorded receipts and student course payment balances."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Payments'],
        ]"
    >
        <x-slot:actions>
            @can('financial-reports.view')
                <a href="{{ route('admin.finance.overview') }}" class="saas-btn-secondary">Financial Overview</a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Financial KPIs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.kpi-card label="Agreed Fees" :value="number_format((float) $totalFees, 2)" tone="navy" />
        <x-ui.kpi-card label="Payments Received" :value="number_format((float) $totalReceived, 2)" tone="success" />
        <x-ui.kpi-card label="Outstanding" :value="number_format((float) $totalOutstanding, 2)" tone="warning" />
        <x-ui.kpi-card label="Fully Paid Plans" :value="number_format((int) $fullyPaidCount)" tone="blue" />
    </div>

    {{-- Student Balances --}}
    <section class="saas-card overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 lg:flex-row lg:items-center">
            <div class="min-w-0 flex-1">
                <input type="search" wire:model.live.debounce.350ms="search" placeholder="Search student or receipt..." class="saas-input py-2">
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:w-auto">
                <select wire:model.live="statusFilter" class="saas-select py-2">
                    <option value="">All plan statuses</option>
                    <option value="pending">Pending</option>
                    <option value="partially_paid">Partially paid</option>
                    <option value="fully_paid">Fully paid</option>
                </select>
                <select wire:model.live="methodFilter" class="saas-select py-2">
                    <option value="">All payment methods</option>
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank transfer</option>
                    <option value="card">Card</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <div wire:loading class="border-b border-slate-100 bg-blue-50/40 px-5 py-2 text-xs font-medium text-[#2563EB]">
            Updating payments…
        </div>

        <div class="px-5 pt-5 pb-3">
            <h2 class="text-base font-bold text-slate-900">Student Balances</h2>
        </div>

        <div class="saas-table-wrap">
            <table class="saas-table min-w-[850px]">
                <thead>
                    <tr>
                        <th class="saas-th">Student</th>
                        <th class="saas-th">Plan</th>
                        <th class="saas-th">Agreed fee</th>
                        <th class="saas-th">Received</th>
                        <th class="saas-th">Outstanding</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($plans as $plan)
                        <tr wire:key="payment-plan-{{ $plan->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td">
                                <a href="{{ route('admin.students.view', $plan->student) }}" class="font-semibold text-[#172554] hover:text-[#2563EB] hover:underline">
                                    {{ $plan->student->full_name }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $plan->student->student_number }} &middot; {{ $plan->student->nic_number }}</p>
                            </td>
                            <td class="saas-td text-slate-700">
                                {{ str($plan->plan_type)->replace('_', ' ')->title() }} &middot; {{ $plan->number_of_installments }} part(s)
                            </td>
                            <td class="saas-td tabular-nums">{{ number_format((float) $plan->total_agreed_fee, 2) }}</td>
                            <td class="saas-td tabular-nums text-emerald-700 font-medium">{{ number_format((float) $plan->total_amount_paid, 2) }}</td>
                            <td class="saas-td tabular-nums font-bold text-slate-900">{{ number_format((float) $plan->outstanding_balance, 2) }}</td>
                            <td class="saas-td">
                                <x-ui.badge :variant="$plan->payment_status === 'fully_paid' ? 'success' : ($plan->payment_status === 'partially_paid' ? 'warning' : 'neutral')" size="xs">
                                    {{ str($plan->payment_status)->replace('_', ' ')->title() }}
                                </x-ui.badge>
                            </td>
                            <td class="saas-td text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.students.view', $plan->student) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">View</a>
                                    @if ((float) $plan->outstanding_balance > 0 && auth()->user()->can('payments.manage'))
                                        <a href="{{ route('admin.payments.create', $plan->student) }}" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Receive</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No student payment plans match this search" description="Try clearing or adjusting your search filters." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-5">{{ $plans->links() }}</div>
    </section>

    {{-- Recorded Receipts --}}
    <section class="saas-card overflow-hidden">
        <div class="saas-card-header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Recorded Receipts</h2>
                <p class="mt-0.5 text-xs text-slate-500">Official payment receipts issued to students.</p>
            </div>
        </div>
        <div class="saas-table-wrap">
            <table class="saas-table min-w-[750px]">
                <thead>
                    <tr>
                        <th class="saas-th">Receipt</th>
                        <th class="saas-th">Student</th>
                        <th class="saas-th">Date</th>
                        <th class="saas-th">Method</th>
                        <th class="saas-th">Amount</th>
                        <th class="saas-th">Received by</th>
                        <th class="saas-th text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($paymentRows as $payment)
                        <tr wire:key="payment-row-{{ $payment->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td font-mono text-xs font-bold text-[#172554]">{{ $payment->receipt_number }}</td>
                            <td class="saas-td">
                                <p class="font-semibold text-slate-900">{{ $payment->student->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $payment->student->student_number }}</p>
                            </td>
                            <td class="saas-td">{{ $payment->payment_date->format(config('school.date_format', 'd M Y')) }}</td>
                            <td class="saas-td">
                                <x-ui.badge variant="blue" size="xs">{{ str($payment->payment_method)->replace('_', ' ')->title() }}</x-ui.badge>
                            </td>
                            <td class="saas-td font-bold tabular-nums text-slate-900">{{ number_format((float) $payment->amount, 2) }}</td>
                            <td class="saas-td">{{ $payment->receivedBy?->name ?? '—' }}</td>
                            <td class="saas-td text-right">
                                <a class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-100" href="{{ route('admin.payments.receipt', $payment) }}">
                                    Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No recorded payments found" description="Planned installments are not receipts." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-5">{{ $paymentRows->links() }}</div>
    </section>
</div>
