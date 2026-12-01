<div class="space-y-5">
    <x-ui.page-header
        title="My Assigned Students"
        description="Only active category assignments are listed."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('coach.dashboard')],
            ['label' => 'Assigned Students'],
        ]"
    />

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="search" wire:model.live.debounce.350ms="search" placeholder="Search student name or number..." class="saas-input py-3">
        <select wire:model.live="progressFilter" class="saas-select py-3">
            <option value="">All progress</option>
            <option value="not_started">Not started</option>
            <option value="in_progress">In progress</option>
            <option value="completed">Completed</option>
            <option value="over_hours">Over required hours</option>
        </select>
    </div>

    <div wire:loading class="text-xs font-medium text-[#2563EB]">Updating assigned students…</div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @forelse($rows as $enrollment)
            @php($metric = $progress[$enrollment->id])
            <article wire:key="coach-student-{{ $enrollment->id }}" class="saas-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="truncate text-lg font-bold text-slate-900">{{ $enrollment->student->full_name }}</h2>
                            <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $enrollment->student->student_number }}</p>
                        </div>
                        <x-ui.badge variant="blue" size="sm">{{ $metric['percentage'] }}%</x-ui.badge>
                    </div>

                    <a href="tel:{{ $enrollment->student->contact_number }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-[#2563EB] hover:underline">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        <span>{{ $enrollment->student->contact_number }}</span>
                    </a>

                    <p class="mt-3 border-t border-slate-100 pt-3 text-sm font-semibold text-slate-800">
                        {{ $enrollment->vehicleCategory->category_code }} — {{ $enrollment->vehicleCategory->category_name }}
                    </p>

                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Required</p>
                            <p class="mt-1 text-sm font-bold tabular-nums text-slate-900">{{ number_format($metric['required_hours'], 2) }}h</p>
                        </div>
                        <div class="rounded-xl bg-emerald-50/70 p-2.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-700">Done</p>
                            <p class="mt-1 text-sm font-bold tabular-nums text-emerald-800">{{ number_format($metric['completed_hours'], 2) }}h</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Remaining</p>
                            <p class="mt-1 text-sm font-bold tabular-nums text-slate-900">{{ number_format($metric['remaining_hours'], 2) }}h</p>
                        </div>
                    </div>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ min(100, $metric['percentage']) }}%"></div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 pt-2">
                    <x-ui.badge :variant="$metric['status'] === 'completed' ? 'success' : ($metric['status'] === 'in_progress' ? 'blue' : 'neutral')" size="xs">
                        {{ str($metric['status'])->replace('_', ' ')->title() }}
                    </x-ui.badge>
                    @can('training.record')
                        <a href="{{ route('coach.training.record', $enrollment->id) }}" class="saas-btn-primary py-2.5 px-4 text-sm">
                            Record session
                        </a>
                    @endcan
                </div>
            </article>
        @empty
            <div class="saas-card md:col-span-2">
                <x-ui.empty-state title="No active student assignments" description="No active student assignments match your current search or filter." />
            </div>
        @endforelse
    </div>

    <div>{{ $rows->links() }}</div>
</div>
