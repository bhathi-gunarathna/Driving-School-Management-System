<div class="space-y-6">
    <div class="print:hidden">
        <x-ui.page-header
            :title="$trial->trial_number"
            :description="$trial->trial_date->format('l, d M Y') . ' · ' . ($trial->location ?: 'Location not set')"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Trials', 'url' => route('admin.trials.index')],
                ['label' => $trial->trial_number],
            ]"
        >
            <x-slot:actions>
                <a href="{{ route('admin.trials.index') }}" class="saas-btn-secondary">Back to Trials</a>
                <button type="button" onclick="window.print()" class="saas-btn-secondary">
                    Print participant list / Save PDF
                </button>
                @can('trials.manage')
                    @if($trial->status === 'scheduled')
                        @if(!$trial->trial_date->isFuture())
                            <button type="button" wire:click="updateTrialStatus('completed')" wire:confirm="Mark this trial completed?" class="saas-btn-accent bg-emerald-600 hover:bg-emerald-700">
                                Mark completed
                            </button>
                        @endif
                        <button type="button" wire:click="updateTrialStatus('cancelled')" wire:confirm="Cancel this trial? Existing participants and results will be retained." class="saas-btn-danger">
                            Cancel trial
                        </button>
                    @endif
                @endcan
            </x-slot:actions>
        </x-ui.page-header>
    </div>

    @php($school = \App\Models\SystemSetting::current())
    <header class="hidden print:flex print:items-center print:justify-between print:border-b print:pb-4">
        <div>
            <h1 class="text-xl font-bold">{{ $school->school_name ?: config('app.name') }}</h1>
            <p class="text-xs">{{ $school->address }} &middot; {{ $school->contact_number }} &middot; {{ $school->email }}</p>
        </div>
        @php($trialLogoUrl = $school->logoUrl())
        @if($trialLogoUrl)
            <img src="{{ $trialLogoUrl }}" alt="School logo" class="h-14 max-w-40 object-contain">
        @endif
    </header>

    <section class="saas-card p-6 print:border-0 print:p-0 print:shadow-none">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">{{ $school->school_name ?: config('app.name') }} &middot; Trial Participant Roster</p>
                <h2 class="mt-1.5 text-xl font-bold text-slate-900">{{ $trial->trial_number }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $trial->trial_date->format(config('school.date_format', 'd M Y')) }} &middot; Reporting {{ $trial->reporting_time ? substr($trial->reporting_time, 0, 5) : '—' }} &middot; {{ $trial->location ?: '—' }}
                </p>
            </div>
            <x-ui.badge :variant="$trial->status === 'scheduled' ? 'blue' : ($trial->status === 'completed' ? 'success' : 'neutral')">
                {{ str($trial->status)->title() }}
            </x-ui.badge>
        </div>

        @if($trial->notes)
            <p class="mt-4 rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 text-sm text-slate-600">{{ $trial->notes }}</p>
        @endif

        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3 print:hidden">
            <input type="search" wire:model.live.debounce.300ms="participantSearch" placeholder="Search participants by name or number..." class="saas-input py-2">
            <select wire:model.live="categoryFilter" class="saas-select py-2">
                <option value="">All vehicle categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->category_code }} — {{ $category->category_name }}</option>
                @endforeach
            </select>
            <select wire:model.live="resultFilter" class="saas-select py-2"><option value="">All result statuses</option><option value="passed">Passed</option><option value="failed">Failed</option><option value="pending">Pending</option><option value="absent">Absent</option></select>
        </div>

        <p class="mt-4 text-xs font-bold uppercase tracking-widest text-slate-400">Trial results · student activity feed</p>
        <div class="mt-3 space-y-4 print:border-slate-300">
                    @forelse($participants as $participant)
                        <article wire:key="trial-participant-{{ $participant->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3"><div class="flex items-center gap-3"><input type="checkbox" wire:model="selectedResultStudents" value="{{ $participant->student_id }}" aria-label="Select result notification for {{ $participant->student->full_name }}" class="print:hidden"><div><h3 class="font-bold text-slate-900">{{ $participant->student->full_name }}</h3><p class="mt-1 text-xs text-slate-500">Registration {{ $participant->student->student_number }} · {{ $participant->student->contact_number }}</p></div></div><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $participant->categoryResults->count() }} categories</span></div>
                                <div class="grid gap-3 md:grid-cols-2">
                                    @foreach($participant->categoryResults as $categoryResult)
                                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-3">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <p class="text-sm font-semibold text-slate-900">{{ $categoryResult->enrollment->vehicleCategory->category_code }} — {{ $categoryResult->enrollment->vehicleCategory->category_name }}</p>
                                                <x-ui.badge :variant="$categoryResult->result === 'passed' ? 'success' : ($categoryResult->result === 'failed' ? 'danger' : ($categoryResult->result === 'absent' ? 'neutral' : 'warning'))" size="xs">
                                                    {{ str($categoryResult->result)->title() }}
                                                </x-ui.badge>
                                            </div>

                                            @if($categoryResult->recordedBy)
                                                <p class="mt-1 text-xs text-slate-500">Recorded by {{ $categoryResult->recordedBy->name }} &middot; {{ $categoryResult->recorded_at?->format('d M Y H:i') }}</p>
                                            @endif
                                            @if($categoryResult->notes)
                                                <p class="mt-1 text-xs text-slate-600">{{ $categoryResult->notes }}</p>
                                            @endif

                                            @can('trials.results.record')
                                                @if($trial->status !== 'cancelled' && !$trial->trial_date->isFuture())
                                                    <div class="mt-2.5 flex flex-wrap gap-2 print:hidden">
                                                        <input type="text" wire:model="resultNotes.{{ $categoryResult->id }}" placeholder="Result note (optional)" class="saas-input min-w-0 flex-1 py-1.5 px-3 text-xs">
                                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'passed')" wire:confirm="Record or correct this result to Passed? The change will be audited." class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 cursor-pointer">Passed</button>
                                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'failed')" wire:confirm="Record or correct this result to Failed? The change will be audited." class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 cursor-pointer">Failed</button>
                                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'absent')" class="rounded-lg bg-slate-500 px-3 py-1.5 text-xs font-semibold text-white">Absent</button>
                                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'pending')" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white">Pending</button>
                                                    </div>
                                                @endif
                                            @endcan

                                            @if($categoryResult->history->isNotEmpty())
                                                <details class="mt-2 text-xs text-slate-500 print:hidden">
                                                    <summary class="cursor-pointer font-medium hover:text-slate-700">Result audit history</summary>
                                                    @foreach($categoryResult->history as $history)
                                                        <p class="mt-1 pl-2">{{ $history->previous_result ? str($history->previous_result)->title() : 'Pending' }} &rarr; {{ str($history->new_result)->title() }} by {{ $history->changedBy->name }} on {{ $history->recorded_at->format('d M Y H:i') }}</p>
                                                    @endforeach
                                                </details>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">No participants match this search.</div>
                    @endforelse
        </div>
        <div class="mt-4 print:hidden">{{ $participants->links() }}</div>
        @can('trials.manage')<div class="mt-5 grid gap-3 rounded-xl border border-blue-100 bg-blue-50/50 p-4 print:hidden md:grid-cols-[1fr_auto]"><textarea wire:model="resultMessage" rows="3" class="saas-input" placeholder="Result notification template. Use {student_name}, {registration_number}, {results}, {school_name}."></textarea><div class="flex flex-col gap-2"><button type="button" wire:click="previewResultSms" class="saas-btn-secondary">Preview result SMS</button><button type="button" wire:click="sendResultSms" wire:confirm="Send practical result SMS to the selected students? Confirm the results are ready to share." class="saas-btn-primary">Send selected ({{ count($selectedResultStudents) }})</button></div>@if($resultPreview)<p class="whitespace-pre-wrap rounded-lg bg-white p-3 text-sm md:col-span-2">{{ $resultPreview }}</p>@endif @error('selectedResultStudents')<p class="text-sm text-red-600 md:col-span-2">{{ $message }}</p>@enderror @error('resultMessage')<p class="text-sm text-red-600 md:col-span-2">{{ $message }}</p>@enderror</div>@endcan
    </section>

    @can('trials.manage')
        @if($trial->status === 'scheduled' && ($trial->trial_date->isToday() || $trial->trial_date->isFuture()))
            <section class="saas-card overflow-hidden print:hidden">
                <div class="saas-card-header">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Assign Student Categories</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Training warnings are advisory. The Owner may still assign students with remaining hours.</p>
                    </div>
                </div>
                <div class="space-y-5 p-6">
                    <div>
                        <label for="trial-student-select" class="saas-label">Active student</label>
                        <select id="trial-student-select" wire:model.live="studentId" class="saas-select">
                            <option value="">Choose student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->student_number }} — {{ $student->full_name }}</option>
                            @endforeach
                        </select>
                        @error('studentId')<p class="saas-error">{{ $message }}</p>@enderror
                    </div>

                    @if($studentId !== '')
                        <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                            @foreach($selectedEnrollments as $enrollment)
                                @php($alreadyAssigned = in_array($enrollment->id, $assignedEnrollmentIds, true))
                                <label class="flex items-start gap-3 rounded-xl border p-4 transition {{ $alreadyAssigned ? 'bg-slate-50 opacity-60' : 'border-slate-200 hover:border-blue-300 cursor-pointer' }}">
                                    <input type="checkbox" wire:model="enrollmentIds" value="{{ $enrollment->id }}" @disabled($alreadyAssigned) class="mt-1 rounded border-slate-300 text-[#2563EB]">
                                    <span>
                                        <span class="block text-sm font-semibold text-slate-900">{{ $enrollment->vehicleCategory->category_code }} — {{ $enrollment->vehicleCategory->category_name }}</span>
                                        <span class="mt-1 block text-xs text-slate-500">Required {{ number_format($enrollment->progress['required_hours'], 2) }}h &middot; Completed {{ number_format($enrollment->progress['completed_hours'], 2) }}h &middot; Remaining {{ number_format($enrollment->progress['remaining_hours'], 2) }}h</span>
                                        @if($enrollment->progress['remaining_hours'] > 0)
                                            <span class="mt-2 block text-xs font-medium text-amber-700">Training remaining; Owner may proceed with assignment.</span>
                                        @endif
                                        @if($alreadyAssigned)
                                            <span class="mt-2 block text-xs text-slate-500">Already included in this trial.</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('enrollmentIds')<p class="saas-error">{{ $message }}</p>@enderror
                        @error('enrollmentIds.*')<p class="saas-error">{{ $message }}</p>@enderror

                        <button type="button" wire:click="addParticipant" wire:loading.attr="disabled" class="saas-btn-primary">
                            <span wire:loading.remove>Add selected categories</span>
                            <span wire:loading>Assigning…</span>
                        </button>
                    @endif
                </div>
            </section>
        @endif
    @endcan

    <style>
        @media print {
            body { background: white !important; }
            .print\:hidden { display: none !important; }
        }
    </style>
</div>
