<div class="space-y-6">
    <x-ui.page-header
        title="Trial Management"
        description="Schedule driving trials, assign student categories, and record examination outcomes."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Trials'],
        ]"
    >
        <x-slot:actions>
            @can('trials.manage')
                <a href="{{ route('admin.trials.create') }}" class="saas-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Create Trial</span>
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.kpi-card label="Upcoming Trials" :value="$upcomingCount" tone="blue" />
        <x-ui.kpi-card label="Completed Trials" :value="$completedCount" tone="success" />
        <x-ui.kpi-card label="Total Participants" :value="$participantCount" tone="navy" />
    </div>

    <section class="saas-card overflow-hidden">
        <div class="grid grid-cols-1 gap-3 border-b border-slate-200 p-5 md:grid-cols-3">
            <input type="search" wire:model.live.debounce.350ms="search" placeholder="Search trial number or location..." class="saas-input py-2">
            <select wire:model.live="statusFilter" class="saas-select py-2">
                <option value="">All trial statuses</option>
                <option value="upcoming">Upcoming</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <input type="date" wire:model.live="dateFilter" class="saas-input py-2">
        </div>

        <div wire:loading class="border-b border-slate-100 bg-blue-50/40 px-5 py-2 text-xs font-medium text-[#2563EB]">
            Updating trials…
        </div>

        <div class="saas-table-wrap">
            <table class="saas-table min-w-[750px]">
                <thead>
                    <tr>
                        <th class="saas-th">Trial</th>
                        <th class="saas-th">Date</th>
                        <th class="saas-th">Reporting</th>
                        <th class="saas-th">Location</th>
                        <th class="saas-th">Students</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trials as $trial)
                        <tr wire:key="trial-{{ $trial->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td font-mono text-xs font-bold text-[#172554]">{{ $trial->trial_number }}</td>
                            <td class="saas-td">{{ $trial->trial_date->format(config('school.date_format', 'd M Y')) }}</td>
                            <td class="saas-td">{{ $trial->reporting_time ? substr($trial->reporting_time, 0, 5) : '—' }}</td>
                            <td class="saas-td">{{ $trial->location ?: '—' }}</td>
                            <td class="saas-td tabular-nums font-medium">{{ $trial->participants_count }}</td>
                            <td class="saas-td">
                                <x-ui.badge :variant="$trial->status === 'scheduled' ? 'blue' : ($trial->status === 'completed' ? 'success' : 'neutral')" size="xs">
                                    {{ str($trial->status)->title() }}
                                </x-ui.badge>
                            </td>
                            <td class="saas-td text-right">
                                <a href="{{ route('admin.trials.view', $trial) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-100">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No trials match these filters" description="Try adjusting your search or create a new trial schedule." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 p-5">{{ $trials->links() }}</div>
    </section>
</div>
