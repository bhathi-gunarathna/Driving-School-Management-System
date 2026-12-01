<div class="space-y-6" x-data="{ tab: 'all' }">
    <x-ui.page-header
        title="Student Profile"
        :description="'Student number ' . $student->student_number"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Students', 'url' => route('admin.students.index')],
            ['label' => $student->full_name],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.index') }}" class="saas-btn-secondary">Back to Students</a>
            @if ($student->paymentPlan && (float) $student->paymentPlan->outstanding_balance > 0 && auth()->user()->can('payments.manage'))
                <a href="{{ route('admin.payments.create', $student) }}" class="saas-btn-accent">Record Payment</a>
            @endif
            @can('students.update')
                <a href="{{ route('admin.students.edit', $student) }}" class="saas-btn-primary">Edit Student</a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Profile Header Card --}}
    <section class="saas-card overflow-hidden">
        <div class="flex flex-col gap-5 border-b border-slate-200 p-6 sm:flex-row sm:items-center sm:p-8">
            @if ($student->profile_photo_path)
                <img src="{{ route('admin.students.photo', $student) }}" alt="Profile photo of {{ $student->full_name }}" class="h-20 w-20 shrink-0 rounded-2xl border border-slate-200 object-cover shadow-xs">
            @else
                <div aria-label="Default student avatar" class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#172554]/10 text-2xl font-bold text-[#172554]">
                    {{ strtoupper(substr($student->full_name, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="font-mono text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $student->student_number }}</span>
                    <x-ui.badge :variant="$student->status === 'active' ? 'success' : 'danger'" size="xs">
                        {{ ucfirst($student->status) }}
                    </x-ui.badge>
                </div>
                <h2 class="mt-1 break-words text-xl font-bold text-slate-900 sm:text-2xl">{{ $student->full_name }}</h2>
                <p class="mt-1 text-sm text-slate-500">NIC: {{ $student->nic_number }} &middot; Contact: {{ $student->contact_number }}</p>
            </div>
        </div>

        {{-- Profile Quick Tabs --}}
        <div class="flex gap-1 overflow-x-auto border-b border-slate-200 bg-slate-50/70 px-4 py-2 sm:px-6" role="tablist" aria-label="Student profile sections">
            @foreach ([
                'all' => 'All Sections',
                'personal' => 'Personal Info',
                'enrollments' => 'Enrollments',
                'training' => 'Training History',
                'trials' => 'Trial Results',
                'payments' => 'Payments',
                'documents' => 'Documents',
            ] as $key => $label)
                <button type="button"
                        role="tab"
                        @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-[#172554] text-white shadow-xs' : 'text-slate-600 hover:bg-white hover:text-slate-900'"
                        class="whitespace-nowrap rounded-xl px-3.5 py-2 text-xs font-semibold transition cursor-pointer">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Personal Information --}}
        <div x-show="tab === 'all' || tab === 'personal'">
            <dl class="grid grid-cols-1 gap-px bg-slate-100 sm:grid-cols-2 lg:grid-cols-3">
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Full Name</dt><dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $student->full_name }}</dd></div>
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Student Number</dt><dd class="mt-1.5 font-mono text-sm font-semibold text-slate-900">{{ $student->student_number }}</dd></div>
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">NIC Number</dt><dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $student->nic_number }}</dd></div>
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Date of Birth</dt><dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $student->date_of_birth->format(config('school.date_format', 'd M Y')) }}</dd></div>
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Contact Number</dt><dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $student->contact_number }}</dd></div>
                <div class="bg-white p-5 sm:p-6"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Registered</dt><dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $student->created_at?->format('d M Y, h:i A') }}</dd></div>
                <div class="bg-white p-5 sm:p-6 sm:col-span-2 lg:col-span-3"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Address</dt><dd class="mt-1.5 whitespace-pre-line text-sm text-slate-700">{{ $student->address }}</dd></div>
            </dl>
        </div>
    </section>

    {{-- Vehicle Category Enrollments --}}
    <section x-show="tab === 'all' || tab === 'enrollments'" class="saas-card overflow-hidden">
        <div class="saas-card-header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Vehicle Category Enrollments</h2>
                <p class="mt-0.5 text-xs text-slate-500">Agreed fees and training hours are preserved from each enrollment date.</p>
            </div>
        </div>
        @if ($student->vehicleCategories->isEmpty())
            <p class="p-6 text-sm text-slate-500">No vehicle categories have been assigned.</p>
        @else
            <div class="saas-table-wrap">
                <table class="saas-table min-w-[600px]">
                    <thead>
                        <tr>
                            <th class="saas-th">Category</th>
                            <th class="saas-th">Agreed Fee</th>
                            <th class="saas-th">Required Hours</th>
                            <th class="saas-th">Enrollment Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($student->vehicleCategories as $category)
                            <tr wire:key="student-category-{{ $category->pivot->id }}">
                                <td class="saas-td">
                                    <p class="font-semibold text-slate-900">{{ $category->category_code }} — {{ $category->category_name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">Category currently {{ $category->is_active ? 'active' : 'inactive' }}</p>
                                </td>
                                <td class="saas-td tabular-nums font-medium">{{ number_format((float) $category->pivot->agreed_fee, 2) }}</td>
                                <td class="saas-td tabular-nums">{{ number_format((float) $category->pivot->required_training_hours, 2) }} hrs</td>
                                <td class="saas-td">
                                    <x-ui.badge :variant="$category->pivot->status === 'active' ? 'success' : 'neutral'" size="xs">{{ ucfirst($category->pivot->status) }}</x-ui.badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t border-slate-200 bg-slate-50/70">
                        <tr>
                            <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide text-slate-700">Current agreed total (active enrollments)</th>
                            <td class="px-5 py-3.5 text-sm font-bold tabular-nums text-slate-900">{{ $totalAgreedFee }}</td>
                            <td class="px-5 py-3.5 text-sm font-bold tabular-nums text-slate-900">{{ $totalTrainingHours }} hrs</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>

    {{-- Training --}}
    <section x-show="tab === 'all' || tab === 'training'" class="saas-card overflow-hidden">
        <div class="saas-card-header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Training</h2>
                <p class="mt-0.5 text-xs text-slate-500">Coach assignments and immutable training history by category enrollment.</p>
            </div>
        </div>
        @forelse($student->enrollments as $enrollment)
            @php($metric = $trainingProgress[$enrollment->id])
            <div wire:key="student-training-{{ $enrollment->id }}" class="border-b border-slate-100 p-5 last:border-b-0 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $enrollment->vehicleCategory->category_code }} — {{ $enrollment->vehicleCategory->category_name }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Enrollment {{ ucfirst($enrollment->status) }} &middot; Required {{ number_format($metric['required_hours'], 2) }} hrs</p>
                    </div>
                    <x-ui.badge :variant="$metric['status'] === 'completed' ? 'success' : ($metric['status'] === 'in_progress' ? 'blue' : 'neutral')" size="xs">
                        {{ str($metric['status'])->replace('_', ' ')->title() }}
                    </x-ui.badge>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 rounded-xl border border-slate-100 bg-slate-50/60 p-4 sm:grid-cols-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Completed</p>
                        <p class="mt-1 text-sm font-bold text-slate-900">{{ number_format($metric['completed_hours'], 2) }} hrs <span class="font-normal text-slate-500">({{ $metric['completed_minutes'] }} min)</span></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Remaining</p>
                        <p class="mt-1 text-sm font-bold text-slate-900">{{ number_format($metric['remaining_hours'], 2) }} hrs</p>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            <span>Progress</span>
                            <span class="text-slate-900">{{ $metric['percentage'] }}%</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ min(100, $metric['percentage']) }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Currently assigned coaches</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse($enrollment->coachAssignments->where('status', 'active') as $assignment)
                            <x-ui.badge variant="blue" size="xs">{{ $assignment->coach->name }}</x-ui.badge>
                        @empty
                            <span class="text-xs text-slate-400">No active coach assigned</span>
                        @endforelse
                    </div>
                    @if($enrollment->coachAssignments->where('status', 'inactive')->isNotEmpty())
                        <details class="mt-2 text-xs text-slate-500">
                            <summary class="cursor-pointer font-medium hover:text-slate-700">Previous coach assignments</summary>
                            <div class="mt-1 space-y-1 pl-2">
                                @foreach($enrollment->coachAssignments->where('status', 'inactive') as $oldAssignment)
                                    <p>{{ $oldAssignment->coach->name }} — deactivated {{ $oldAssignment->deactivated_at?->format(config('school.date_format', 'd M Y')) ?? '—' }}</p>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>

                <div class="mt-5">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Session history</p>
                    <div class="saas-table-wrap rounded-xl border border-slate-100">
                        <table class="saas-table min-w-[520px]">
                            <thead>
                                <tr>
                                    <th class="saas-th py-2.5">Date</th>
                                    <th class="saas-th py-2.5">Coach</th>
                                    <th class="saas-th py-2.5">Duration</th>
                                    <th class="saas-th py-2.5">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($enrollment->trainingSessions as $session)
                                    <tr>
                                        <td class="saas-td py-3">{{ $session->training_date->format(config('school.date_format', 'd M Y')) }}</td>
                                        <td class="saas-td py-3 font-medium text-slate-900">{{ $session->coach->name }}</td>
                                        <td class="saas-td py-3 tabular-nums">{{ intdiv($session->duration_minutes, 60) }}h {{ $session->duration_minutes % 60 }}m</td>
                                        <td class="saas-td py-3 text-slate-500">{{ $session->notes ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-5 py-4 text-xs text-slate-500">No training sessions recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <p class="p-6 text-sm text-slate-500">No category enrollments available for training.</p>
        @endforelse
    </section>

    {{-- Trial History --}}
    <section x-show="tab === 'all' || tab === 'trials'" class="saas-card overflow-hidden">
        <div class="saas-card-header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Trial History</h2>
                <p class="mt-0.5 text-xs text-slate-500">Every category attempt remains in the record, including re-trials and result corrections.</p>
            </div>
        </div>
        @forelse($student->enrollments as $enrollment)
            @php($history = $trialHistory[$enrollment->id])
            <div wire:key="student-trials-{{ $enrollment->id }}" class="border-b border-slate-100 p-5 last:border-0 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="font-bold text-slate-900">{{ $enrollment->vehicleCategory->category_code }} — {{ $enrollment->vehicleCategory->category_name }}</h3>
                    <x-ui.badge variant="navy" size="xs">{{ $history['status'] }}</x-ui.badge>
                </div>
                <div class="mt-3 saas-table-wrap rounded-xl border border-slate-100">
                    <table class="saas-table min-w-[600px]">
                        <thead>
                            <tr>
                                <th class="saas-th py-2.5">Trial Date</th>
                                <th class="saas-th py-2.5">Trial Number</th>
                                <th class="saas-th py-2.5">Result</th>
                                <th class="saas-th py-2.5">Recorded By</th>
                                <th class="saas-th py-2.5">Recorded At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($history['attempts'] as $attempt)
                                <tr>
                                    <td class="saas-td py-3">{{ $attempt->participant->trial->trial_date->format(config('school.date_format', 'd M Y')) }}</td>
                                    <td class="saas-td py-3 font-mono text-xs font-semibold text-slate-900">{{ $attempt->participant->trial->trial_number }}</td>
                                    <td class="saas-td py-3">
                                        <x-ui.badge :variant="$attempt->result === 'pass' ? 'success' : ($attempt->result === 'fail' ? 'danger' : 'warning')" size="xs">
                                            {{ str($attempt->result)->title() }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="saas-td py-3">{{ $attempt->recordedBy?->name ?? '—' }}</td>
                                    <td class="saas-td py-3 text-slate-500">{{ $attempt->recorded_at?->format('d M Y H:i') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-4 text-xs text-slate-500">Not Yet Attempted</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <p class="p-6 text-sm text-slate-500">No vehicle category enrollments to show.</p>
        @endforelse
    </section>

    {{-- Course Payments --}}
    @can('payments.view')
        <section x-show="tab === 'all' || tab === 'payments'" class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Course Payments</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Installments are planned amounts; received totals come only from recorded payment receipts.</p>
                </div>
                @if($student->paymentPlan && (float) $student->paymentPlan->outstanding_balance > 0 && auth()->user()->can('payments.manage'))
                    <a href="{{ route('admin.payments.create', $student) }}" class="saas-btn-accent text-xs px-3.5 py-2">Record Payment</a>
                @endif
            </div>

            @if(!$student->paymentPlan)
                <div class="p-6">
                    <p class="text-sm text-slate-500">No payment plan exists for this student.</p>
                    @can('payments.manage')
                        <form wire:submit="createPaymentPlan" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                            <div class="min-w-0 flex-1">
                                <label class="saas-label">Set up a plan from saved enrollment fees</label>
                                <select wire:model="newPaymentPlanType" class="saas-select">
                                    <option value="full_payment">Full payment</option>
                                    <option value="two_installments">2 installments</option>
                                    <option value="three_installments">3 installments</option>
                                </select>
                                @error('newPaymentPlanType')<p class="saas-error">{{ $message }}</p>@enderror
                                @error('paymentPlan')<p class="saas-error">{{ $message }}</p>@enderror
                            </div>
                            <button wire:loading.attr="disabled" class="saas-btn-primary">
                                <span wire:loading.remove>Create Payment Plan</span>
                                <span wire:loading>Creating…</span>
                            </button>
                        </form>
                    @endcan
                </div>
            @else
                <div class="grid grid-cols-1 gap-px bg-slate-100 sm:grid-cols-4">
                    <div class="bg-white p-5"><p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Agreed fee</p><p class="mt-1 text-lg font-bold tabular-nums text-slate-900">{{ number_format((float) $student->paymentPlan->total_agreed_fee, 2) }}</p></div>
                    <div class="bg-white p-5"><p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Received</p><p class="mt-1 text-lg font-bold tabular-nums text-emerald-700">{{ number_format((float) $student->paymentPlan->total_amount_paid, 2) }}</p></div>
                    <div class="bg-white p-5"><p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Outstanding</p><p class="mt-1 text-lg font-bold tabular-nums text-amber-700">{{ number_format((float) $student->paymentPlan->outstanding_balance, 2) }}</p></div>
                    <div class="bg-white p-5">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Payment status</p>
                        <p class="mt-1 text-sm font-bold text-slate-900">{{ str($student->paymentPlan->payment_status)->replace('_', ' ')->title() }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ str($student->paymentPlan->plan_type)->replace('_', ' ')->title() }}</p>
                    </div>
                </div>
                <div class="border-t border-slate-100 bg-slate-50/50 p-5">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-slate-600">Planned installment schedule</h3>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        @foreach($student->paymentPlan->installments as $installment)
                            <x-ui.badge variant="neutral" size="xs">{{ $installment->installment_number }}: {{ number_format((float) $installment->planned_amount, 2) }}</x-ui.badge>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="border-t border-slate-200">
                <h3 class="px-6 pt-5 pb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Payment history</h3>
                <div class="saas-table-wrap">
                    <table class="saas-table min-w-[600px]">
                        <thead>
                            <tr>
                                <th class="saas-th">Date</th>
                                <th class="saas-th">Receipt</th>
                                <th class="saas-th">Method</th>
                                <th class="saas-th">Amount</th>
                                <th class="saas-th">Received by</th>
                                <th class="saas-th text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($student->payments as $payment)
                                <tr wire:key="student-payment-{{ $payment->id }}">
                                    <td class="saas-td">{{ $payment->payment_date->format(config('school.date_format', 'd M Y')) }}</td>
                                    <td class="saas-td font-mono text-xs font-semibold text-slate-900">{{ $payment->receipt_number }}</td>
                                    <td class="saas-td">{{ str($payment->payment_method)->replace('_', ' ')->title() }}</td>
                                    <td class="saas-td font-semibold tabular-nums text-slate-900">{{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="saas-td">{{ $payment->receivedBy?->name ?? '—' }}</td>
                                    <td class="saas-td text-right"><a href="{{ route('admin.payments.receipt', $payment) }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Receipt</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-6 py-6 text-sm text-slate-500">No payments have been received.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endcan

    {{-- Medical Report & Documents --}}
    <section x-show="tab === 'all' || tab === 'documents'" class="saas-card p-6">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Medical Report &amp; Documents</h2>
                <p class="mt-0.5 text-xs text-slate-500">Reference number: <span class="font-semibold text-slate-700">{{ $student->medical_report_reference ?: 'Not provided' }}</span></p>
            </div>
        </div>
        @if ($student->medical_report_path)
            <a href="{{ route('admin.students.medical-report', $student) }}" target="_blank" rel="noopener" class="mt-4 inline-block group">
                <img src="{{ route('admin.students.medical-report', $student) }}" alt="Medical report for {{ $student->full_name }}" loading="lazy" class="max-h-96 max-w-full rounded-xl border border-slate-200 object-contain transition group-hover:border-blue-300">
                <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-[#2563EB] group-hover:underline">Open medical report &rarr;</span>
            </a>
        @else
            <p class="mt-4 text-sm text-slate-500">No medical report uploaded.</p>
        @endif
    </section>
</div>
