<div class="space-y-6">
    <x-ui.page-header
        title="Students"
        description="Manage student profiles, vehicle category enrollments, and payment statuses."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Students'],
        ]"
    >
        <x-slot:actions>
            @can('students.create')
                <a href="{{ route('admin.students.create') }}" class="saas-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Register New Student</span>
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    {{-- KPI Summary --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.kpi-card label="Total Students" :value="number_format($totalStudents)" subtitle="All registered students" tone="navy" />
        <x-ui.kpi-card label="Active Students" :value="number_format($activeStudents)" subtitle="Currently active accounts" tone="success" />
        <x-ui.kpi-card label="Inactive Students" :value="number_format($inactiveStudents)" subtitle="Preserved historical records" tone="danger" />
    </div>

    {{-- Student Register Table --}}
    <section class="saas-card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-5 lg:flex-row lg:items-center lg:justify-between sm:p-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">Student Register</h2>
                <p class="mt-0.5 text-xs text-slate-500">Search by name, registration number, NIC, or phone number.</p>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <label class="sr-only" for="student-search">Search students</label>
                <input id="student-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search students..." class="saas-input py-2">

                <label class="sr-only" for="student-status">Filter by status</label>
                <select id="student-status" wire:model.live="statusFilter" class="saas-select py-2">
                    <option value="all">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <label class="sr-only" for="student-category">Filter by vehicle category</label>
                <select id="student-category" wire:model.live="vehicleCategoryFilter" class="saas-select py-2">
                    <option value="">All Vehicle Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category_code }} — {{ $category->category_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div wire:loading wire:target="search,statusFilter,vehicleCategoryFilter" class="border-b border-slate-100 bg-blue-50/40 px-6 py-2 text-xs font-medium text-[#2563EB]">
            Updating results…
        </div>

        <div class="saas-table-wrap">
            <table class="saas-table min-w-[1050px]">
                <thead>
                    <tr>
                        <th class="saas-th">Student</th>
                        <th class="saas-th">NIC &amp; Contact</th>
                        <th class="saas-th">Vehicle Categories</th>
                        <th class="saas-th">Payment</th>
                        <th class="saas-th">Registered</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr wire:key="student-{{ $student->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td">
                                <div class="flex items-center gap-3">
                                    @if ($student->profile_photo_path)
                                        <img src="{{ route('admin.students.photo', $student) }}" alt="{{ $student->full_name }}" loading="lazy" class="h-10 w-10 shrink-0 rounded-xl border border-slate-200 object-cover">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#172554]/10 text-sm font-bold text-[#172554]">
                                            {{ strtoupper(substr($student->full_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.students.view', $student) }}" class="block truncate font-semibold text-slate-900 hover:text-[#2563EB]">
                                            {{ $student->full_name }}
                                        </a>
                                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $student->student_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="saas-td">
                                <p class="font-medium text-slate-800">{{ $student->nic_number }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $student->contact_number }}</p>
                            </td>
                            <td class="saas-td">
                                <div class="flex max-w-60 flex-wrap gap-1.5">
                                    @forelse ($student->vehicleCategories->where('pivot.status', 'active') as $category)
                                        <x-ui.badge variant="blue" size="xs">{{ $category->category_code }}</x-ui.badge>
                                    @empty
                                        <span class="text-xs text-slate-400">No active categories</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="saas-td">
                                @if ($student->paymentPlan)
                                    @php($pStatus = $student->paymentPlan->payment_status)
                                    <x-ui.badge :variant="$pStatus === 'fully_paid' ? 'success' : ($pStatus === 'partially_paid' ? 'warning' : 'neutral')" size="xs">
                                        {{ str($pStatus)->replace('_', ' ')->title() }}
                                    </x-ui.badge>
                                @else
                                    <span class="text-xs text-slate-400">No plan</span>
                                @endif
                            </td>
                            <td class="saas-td text-slate-500">
                                {{ $student->created_at?->format(config('school.date_format', 'd M Y')) }}
                            </td>
                            <td class="saas-td">
                                <x-ui.badge :variant="$student->status === 'active' ? 'success' : 'danger'" size="xs">
                                    {{ ucfirst($student->status) }}
                                </x-ui.badge>
                            </td>
                            <td class="saas-td">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @can('students.view_all')
                                        <a href="{{ route('admin.students.view', $student) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] transition hover:bg-blue-100">View</a>
                                    @endcan
                                    @can('students.update')
                                        <a href="{{ route('admin.students.edit', $student) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Edit</a>
                                        <button type="button"
                                                wire:click="toggleStatus({{ $student->id }})"
                                                wire:confirm="{{ $student->status === 'active' ? 'Deactivate' : 'Activate' }} {{ $student->full_name }}?"
                                                wire:loading.attr="disabled"
                                                wire:target="toggleStatus({{ $student->id }})"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold transition disabled:opacity-50 cursor-pointer {{ $student->status === 'active' ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            <span wire:loading.remove wire:target="toggleStatus({{ $student->id }})">{{ $student->status === 'active' ? 'Deactivate' : 'Activate' }}</span>
                                            <span wire:loading wire:target="toggleStatus({{ $student->id }})">Saving…</span>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state
                                    title="No students found"
                                    :description="$search || $statusFilter !== 'all' || $vehicleCategoryFilter ? 'Try changing your search query or filters.' : 'Register a student to begin building the student register.'"
                                >
                                    @if (!$search && $statusFilter === 'all' && !$vehicleCategoryFilter)
                                        @can('students.create')
                                            <x-slot:action>
                                                <a href="{{ route('admin.students.create') }}" class="saas-btn-primary text-xs">Register First Student</a>
                                            </x-slot:action>
                                        @endcan
                                    @endif
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-6 py-4">
            {{ $students->links() }}
        </div>
    </section>
</div>
