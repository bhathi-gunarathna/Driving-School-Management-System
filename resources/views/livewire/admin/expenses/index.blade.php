<div class="space-y-6">
    <x-ui.page-header
        title="Additional Expenses"
        description="Track vehicle and operating expenses separately from student payment income."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Expenses'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.expenses.reports') }}" class="saas-btn-secondary">Expense Reports</a>
            @can('expenses.manage_categories')
                <a href="{{ route('admin.expenses.categories') }}" class="saas-btn-secondary">Manage Categories</a>
            @endcan
            @can('expenses.create')
                <a href="{{ route('admin.expenses.create') }}" class="saas-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Add Expense</span>
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <section class="saas-card overflow-hidden">
        <div class="grid grid-cols-1 gap-3 border-b border-slate-200 p-5 sm:grid-cols-2 xl:grid-cols-6">
            <input type="search" wire:model.live.debounce.350ms="search" placeholder="Search expenses..." class="saas-input py-2 xl:col-span-2">
            <select wire:model.live="categoryFilter" class="saas-select py-2">
                <option value="">All categories</option>
                @foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
            </select>
            <select wire:model.live="vehicleFilter" class="saas-select py-2">
                <option value="">All vehicles</option>
                @foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }}</option>@endforeach
            </select>
            <select wire:model.live="methodFilter" class="saas-select py-2">
                <option value="">All methods</option>
                @foreach($paymentMethods as $method)<option value="{{ $method }}">{{ str($method)->replace('_', ' ')->title() }}</option>@endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <input type="date" wire:model.live="dateFrom" aria-label="Expense date from" class="saas-input px-2 py-2 text-xs">
                <input type="date" wire:model.live="dateTo" aria-label="Expense date to" class="saas-input px-2 py-2 text-xs">
            </div>
        </div>

        <div wire:loading class="border-b border-slate-100 bg-blue-50/40 px-5 py-2 text-xs font-medium text-[#2563EB]">Loading expenses…</div>

        <div class="saas-table-wrap">
            <table class="saas-table">
                <thead>
                    <tr>
                        <th class="saas-th">Date</th>
                        <th class="saas-th">Title</th>
                        <th class="saas-th">Category</th>
                        <th class="saas-th">Vehicle</th>
                        <th class="saas-th">Method</th>
                        <th class="saas-th">Amount</th>
                        <th class="saas-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($expenses as $expense)
                        <tr wire:key="expense-{{ $expense->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td whitespace-nowrap text-slate-600">{{ $expense->expense_date->format(config('school.date_format', 'd M Y')) }}</td>
                            <td class="saas-td min-w-48">
                                <a href="{{ route('admin.expenses.view', $expense) }}" class="font-semibold text-slate-900 hover:text-[#2563EB]">{{ $expense->title }}</a>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $expense->paid_to ?: 'Paid to not specified' }}</p>
                            </td>
                            <td class="saas-td min-w-40">{{ $expense->category->name }}</td>
                            <td class="saas-td whitespace-nowrap">{{ $expense->vehicle?->registration_number ?? '—' }}</td>
                            <td class="saas-td whitespace-nowrap">
                                <x-ui.badge variant="neutral" size="xs">{{ str($expense->payment_method)->replace('_', ' ')->title() }}</x-ui.badge>
                            </td>
                            <td class="saas-td whitespace-nowrap font-bold tabular-nums text-slate-900">{{ \App\Support\Lkr::format($expense->amount) }}</td>
                            <td class="saas-td whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.expenses.view', $expense) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-100">View</a>
                                    @can('expenses.edit')
                                        <a href="{{ route('admin.expenses.edit', $expense) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    @endcan
                                    @can('expenses.delete')
                                        <button type="button" wire:click="deleteExpense({{ $expense->id }})" wire:confirm="Permanently delete this expense? The audit entry will remain." wire:loading.attr="disabled" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No expenses match these filters" description="Try adjusting your filters or record a new expense." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 p-4">{{ $expenses->links() }}</div>
    </section>
</div>
