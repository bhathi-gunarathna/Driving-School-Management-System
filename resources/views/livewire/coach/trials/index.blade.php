<div class="space-y-5">
    <x-ui.page-header
        title="Upcoming Trials"
        description="Only trials containing your actively assigned student categories are shown."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('coach.dashboard')],
            ['label' => 'Trials'],
        ]"
    />

    @forelse($trials as $trial)
        <article wire:key="coach-trial-{{ $trial->id }}" class="saas-card p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="font-mono text-xs font-bold uppercase tracking-wide text-[#172554]">{{ $trial->trial_number }}</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $trial->trial_date->format('D, d M Y') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Reporting {{ $trial->reporting_time ? substr($trial->reporting_time, 0, 5) : '—' }} &middot; {{ $trial->location ?: 'Location not set' }}
                    </p>
                </div>
                <a href="{{ route('coach.trials.view', $trial) }}" class="saas-btn-primary py-3 px-5">
                    View relevant students
                </a>
            </div>

            <div class="mt-4 space-y-3">
                @foreach($trial->participants as $participant)
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                        <p class="font-semibold text-slate-900">
                            {{ $participant->student->full_name }}
                            <span class="ml-1.5 font-mono text-xs font-normal text-slate-500">{{ $participant->student->student_number }}</span>
                        </p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($participant->categoryResults as $result)
                                <x-ui.badge :variant="$result->result === 'passed' ? 'success' : ($result->result === 'failed' ? 'danger' : 'warning')" size="xs">
                                    {{ $result->enrollment->vehicleCategory->category_code }} &middot; {{ str($result->result)->title() }}
                                </x-ui.badge>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </article>
    @empty
        <div class="saas-card">
            <x-ui.empty-state title="No upcoming trials" description="No upcoming trials include students and categories currently assigned to you." />
        </div>
    @endforelse
</div>
