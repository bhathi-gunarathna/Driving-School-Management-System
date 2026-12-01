<div class="space-y-6">
    <x-ui.page-header
        :title="'Welcome, ' . auth()->user()->name"
        description="Your assigned students, training hours, and upcoming trial schedules."
    >
        <x-slot:actions>
            <a href="{{ route('coach.training.index') }}" class="saas-btn-primary w-full sm:w-auto py-3">
                View Assigned Students
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Mobile-first 2-column KPI grid --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
        <x-ui.kpi-card label="Assigned students" :value="$assignedStudents" tone="navy" />
        <x-ui.kpi-card label="Assigned Categories" :value="$assignedCategories" tone="blue" />
        <x-ui.kpi-card label="Sessions Recorded" :value="$sessionCount" tone="info" />
        <x-ui.kpi-card label="In Training" :value="$underway" tone="warning" />
        <x-ui.kpi-card label="Completed Hours" :value="$completedHours . 'h'" tone="success" />
        <x-ui.kpi-card label="Remaining Hours" :value="$pendingHours . 'h'" tone="neutral" />
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        {{-- Recent Training Activity --}}
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <h2 class="text-base font-bold text-slate-900">Recent Training Activity</h2>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse($recentTraining as $session)
                    <div class="flex items-center justify-between gap-3 py-3.5 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $session->enrollment->student->full_name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $session->enrollment->vehicleCategory->category_code }} &middot; {{ $session->training_date->format(config('school.date_format', 'd M Y')) }}</p>
                        </div>
                        <x-ui.badge variant="blue" size="xs">{{ number_format($session->duration_minutes / 60, 2) }} hrs</x-ui.badge>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">No training sessions recorded for your active assignments.</p>
                @endforelse
            </div>
        </section>

        {{-- Upcoming Relevant Trials --}}
        @can('trials.view_assigned')
            <section class="saas-card overflow-hidden">
                <div class="saas-card-header">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Upcoming Relevant Trials</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Trials with your active category assignments.</p>
                    </div>
                    <a href="{{ route('coach.trials.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View all &rarr;</a>
                </div>
                <div class="space-y-3 p-5">
                    @forelse($upcomingTrials as $trial)
                        <a href="{{ route('coach.trials.view', $trial) }}" class="block rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 transition hover:border-blue-200 hover:bg-blue-50/50">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-mono text-xs font-bold text-[#172554]">{{ $trial->trial_number }}</p>
                                <x-ui.badge variant="navy" size="xs">{{ $trial->participants->count() }} student(s)</x-ui.badge>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-slate-900">{{ $trial->trial_date->format(config('school.date_format', 'd M Y')) }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $trial->location ?: 'Location not set' }}</p>
                        </a>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-6 text-center text-sm text-slate-500">No relevant upcoming trials.</p>
                    @endforelse
                </div>
            </section>
        @endcan
    </div>
</div>
