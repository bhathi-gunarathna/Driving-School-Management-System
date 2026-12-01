<div class="space-y-6">
    <x-ui.page-header
        title="Training Management"
        description="Category enrollments, coach assignments, and completed training hour progress."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Training'],
        ]"
    />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.kpi-card label="Required Training Hours" :value="$totalHours . ' hrs'" tone="navy" />
        <x-ui.kpi-card label="Completed Training Hours" :value="$completedHours . ' hrs'" tone="success" />
        <x-ui.kpi-card label="Remaining Training Hours" :value="$remainingHours . ' hrs'" tone="warning" />
    </div>

    <section class="saas-card overflow-hidden">
        <div class="grid grid-cols-1 gap-3 border-b border-slate-200 p-5 sm:grid-cols-2 xl:grid-cols-4">
            <input type="search" wire:model.live.debounce.350ms="search" placeholder="Search student number or name..." class="saas-input py-2">
            <select wire:model.live="coachFilter" class="saas-select py-2">
                <option value="">All coaches</option>
                @foreach($coaches as $coach)
                    <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="categoryFilter" class="saas-select py-2">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->category_code }} — {{ $category->category_name }}</option>
                @endforeach
            </select>
            <select wire:model.live="progressFilter" class="saas-select py-2">
                <option value="">All progress</option>
                <option value="not_started">Not started</option>
                <option value="in_progress">In progress</option>
                <option value="completed">Completed</option>
                <option value="over_hours">Over required hours</option>
            </select>
        </div>

        <div wire:loading class="border-b border-slate-100 bg-blue-50/40 px-5 py-2 text-xs font-medium text-[#2563EB]">
            Updating training list…
        </div>

        <div class="saas-table-wrap">
            <table class="saas-table min-w-[1100px]">
                <thead>
                    <tr>
                        <th class="saas-th">Student</th>
                        <th class="saas-th">Category</th>
                        <th class="saas-th">Assigned Coaches</th>
                        <th class="saas-th">Required</th>
                        <th class="saas-th">Completed</th>
                        <th class="saas-th">Remaining</th>
                        <th class="saas-th">Progress</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th">Manage Assignment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $enrollment)
                        @php($metric = $progressById[$enrollment->id])
                        <tr wire:key="training-enrollment-{{ $enrollment->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td">
                                <a href="{{ route('admin.students.view', $enrollment->student) }}" class="font-semibold text-slate-900 hover:text-[#2563EB]">
                                    {{ $enrollment->student->full_name }}
                                </a>
                                <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $enrollment->student->student_number }}</p>
                            </td>
                            <td class="saas-td font-medium text-slate-800">
                                {{ $enrollment->vehicleCategory->category_code }} — {{ $enrollment->vehicleCategory->category_name }}
                            </td>
                            <td class="saas-td">
                                <div class="space-y-1.5">
                                    @forelse($enrollment->coachAssignments->where('status', 'active') as $assignment)
                                        <div class="flex items-center gap-2 text-xs">
                                            <x-ui.badge variant="blue" size="xs">{{ $assignment->coach->name }}</x-ui.badge>
                                            @can('training.manage')
                                                <button type="button"
                                                        wire:click="deactivateAssignment({{ $assignment->id }})"
                                                        wire:confirm="Deactivate this coach assignment? Existing sessions will remain."
                                                        class="font-medium text-red-600 hover:underline cursor-pointer">
                                                    Deactivate
                                                </button>
                                            @endcan
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-400">No active coach</span>
                                    @endforelse
                                </div>
                                @if($enrollment->coachAssignments->where('status', 'inactive')->isNotEmpty())
                                    <details class="mt-2 text-xs text-slate-500">
                                        <summary class="cursor-pointer font-medium hover:text-slate-700">Assignment history</summary>
                                        <div class="mt-1 space-y-1 pl-2">
                                            @foreach($enrollment->coachAssignments->where('status', 'inactive') as $oldAssignment)
                                                <p>{{ $oldAssignment->coach->name }} — deactivated {{ $oldAssignment->deactivated_at?->format(config('school.date_format', 'd M Y')) ?? '—' }}</p>
                                            @endforeach
                                        </div>
                                    </details>
                                @endif
                            </td>
                            <td class="saas-td tabular-nums">{{ number_format($metric['required_hours'], 2) }} hrs</td>
                            <td class="saas-td tabular-nums font-medium text-emerald-700">{{ number_format($metric['completed_hours'], 2) }} hrs</td>
                            <td class="saas-td tabular-nums">{{ number_format($metric['remaining_hours'], 2) }} hrs</td>
                            <td class="saas-td">
                                <div class="h-2 w-28 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ min(100, $metric['percentage']) }}%"></div>
                                </div>
                                <span class="mt-1 block text-xs font-medium text-slate-500">{{ $metric['percentage'] }}%</span>
                            </td>
                            <td class="saas-td">
                                <x-ui.badge :variant="$metric['status'] === 'completed' ? 'success' : ($metric['status'] === 'in_progress' ? 'blue' : 'neutral')" size="xs">
                                    {{ str($metric['status'])->replace('_', ' ')->title() }}
                                </x-ui.badge>
                            </td>
                            <td class="saas-td">
                                @can('training.manage')
                                    <div class="flex min-w-52 gap-2">
                                        <select wire:model="coachSelections.{{ $enrollment->id }}" class="saas-select py-1.5 px-2.5 text-xs">
                                            <option value="">Choose coach</option>
                                            @foreach($coaches as $coach)
                                                <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" wire:click="assignCoach({{ $enrollment->id }})" wire:loading.attr="disabled" class="saas-btn-accent px-3 py-1.5 text-xs">
                                            Assign
                                        </button>
                                    </div>
                                    @error('coachId')<p class="saas-error">{{ $message }}</p>@enderror
                                @else
                                    <span class="text-xs text-slate-400">View only</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <x-ui.empty-state title="No training enrollments found" description="No active student category enrollments match these filters." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 p-5">{{ $rows->links() }}</div>
    </section>
</div>
