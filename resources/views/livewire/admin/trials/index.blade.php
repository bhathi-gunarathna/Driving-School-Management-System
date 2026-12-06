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
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.trials.view', $trial) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-100">View</a>
                                    @can('trials.manage')
                                        <button type="button" wire:click="editTrial({{ $trial->id }})" title="Edit trial" aria-label="Edit {{ $trial->trial_number }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</button>
                                        <button type="button" wire:click="deleteTrial({{ $trial->id }})" wire:confirm="Delete Record? Are you sure you want to delete trial {{ $trial->trial_number }}? This action may affect related information." wire:loading.attr="disabled" title="Delete trial" aria-label="Delete {{ $trial->trial_number }}" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 disabled:opacity-50">Delete</button>
                                    @endcan
                                </div>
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
    @error('deleteTrial') <p role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $message }}</p> @enderror
    @if ($editingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true" aria-labelledby="trial-edit-title">
            <form wire:submit="saveTrial" class="w-full max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-2xl">
                <div><h2 id="trial-edit-title" class="text-lg font-bold text-slate-900">Edit Trial</h2><p class="text-sm text-slate-500">Update schedule details. Participant and result history will be kept.</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-medium text-slate-700">Date<input type="date" wire:model="trialDate" class="saas-input mt-1 w-full">@error('trialDate')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</label>
                    <label class="text-sm font-medium text-slate-700">Reporting time<input type="time" wire:model="reportingTime" class="saas-input mt-1 w-full">@error('reportingTime')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</label>
                    <label class="text-sm font-medium text-slate-700 sm:col-span-2">Location<input type="text" wire:model="location" maxlength="255" class="saas-input mt-1 w-full">@error('location')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</label>
                    <label class="text-sm font-medium text-slate-700 sm:col-span-2">Notes<textarea wire:model="notes" rows="3" class="saas-input mt-1 w-full"></textarea>@error('notes')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</label>
                </div>
                <div class="flex justify-end gap-3"><button type="button" wire:click="cancelEdit" class="saas-btn-secondary">Cancel</button><button type="submit" wire:loading.attr="disabled" class="saas-btn-primary disabled:opacity-50">Save changes</button></div>
            </form>
        </div>
    @endif
</div>
