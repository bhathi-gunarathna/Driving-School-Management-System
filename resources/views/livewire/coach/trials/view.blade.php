<div class="mx-auto max-w-4xl space-y-5">
    <x-ui.page-header
        :title="$trialDetails->trial_number"
        :description="$trialDetails->trial_date->format('l, d M Y') . ' · Reporting ' . ($trialDetails->reporting_time ? substr($trialDetails->reporting_time, 0, 5) : '—') . ' · ' . ($trialDetails->location ?: '—')"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('coach.dashboard')],
            ['label' => 'Trials', 'url' => route('coach.trials.index')],
            ['label' => $trialDetails->trial_number],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('coach.trials.index') }}" class="saas-btn-secondary">Back to Trials</a>
        </x-slot:actions>
    </x-ui.page-header>

    @foreach($trialDetails->participants as $participant)
        <article wire:key="coach-trial-student-{{ $participant->id }}" class="saas-card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">{{ $participant->student->full_name }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        <span class="font-mono">{{ $participant->student->student_number }}</span> &middot;
                        <a href="tel:{{ $participant->student->contact_number }}" class="text-[#2563EB] hover:underline">{{ $participant->student->contact_number }}</a>
                    </p>
                </div>
            </div>

            <div class="mt-4 space-y-3">
                @foreach($participant->categoryResults as $categoryResult)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-semibold text-slate-900">{{ $categoryResult->enrollment->vehicleCategory->category_code }} — {{ $categoryResult->enrollment->vehicleCategory->category_name }}</p>
                            <x-ui.badge :variant="$categoryResult->result === 'passed' ? 'success' : ($categoryResult->result === 'failed' ? 'danger' : 'warning')" size="xs">
                                {{ str($categoryResult->result)->title() }}
                            </x-ui.badge>
                        </div>

                        @if($categoryResult->recordedBy)
                            <p class="mt-1.5 text-xs text-slate-500">Recorded by {{ $categoryResult->recordedBy->name }} &middot; {{ $categoryResult->recorded_at?->format('d M Y H:i') }}</p>
                        @endif
                        @if($categoryResult->notes)
                            <p class="mt-2 text-sm text-slate-600">{{ $categoryResult->notes }}</p>
                        @endif

                        @can('trials.results.record')
                            @if(!$trialDetails->trial_date->isFuture())
                                <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                                    <input type="text" wire:model="resultNotes.{{ $categoryResult->id }}" placeholder="Result note (optional)" class="saas-input py-2.5 flex-1">
                                    <div class="grid grid-cols-2 gap-2 sm:flex">
                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'passed')" wire:confirm="Record or correct to Passed? The change is audited." class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700 cursor-pointer">Passed</button>
                                        <button type="button" wire:click="recordResult({{ $categoryResult->id }}, 'failed')" wire:confirm="Record or correct to Failed? The change is audited." class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700 cursor-pointer">Failed</button>
                                    </div>
                                </div>
                            @endif
                        @endcan

                        @if($categoryResult->history->isNotEmpty())
                            <details class="mt-3 text-xs text-slate-500">
                                <summary class="cursor-pointer font-medium hover:text-slate-700">Result history</summary>
                                @foreach($categoryResult->history as $history)
                                    <p class="mt-1 pl-2">{{ $history->previous_result ? str($history->previous_result)->title() : 'Pending' }} &rarr; {{ str($history->new_result)->title() }} &middot; {{ $history->changedBy->name }} &middot; {{ $history->recorded_at->format('d M Y H:i') }}</p>
                                @endforeach
                            </details>
                        @endif
                    </div>
                @endforeach
            </div>
        </article>
    @endforeach
</div>
