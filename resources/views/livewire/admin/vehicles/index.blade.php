<div class="space-y-6">
    <x-ui.page-header
        title="Vehicle Management"
        description="Manage fleet records, vehicle categories, and document expiry dates."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Vehicles'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.vehicles.expiry') }}" class="saas-btn-secondary">Document Expiry</a>
            @can('vehicles.manage')
                <a href="{{ route('admin.vehicles.create') }}" class="saas-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Add Vehicle</span>
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.kpi-card label="Total Vehicles" :value="$totalVehicles" tone="navy" />
        <x-ui.kpi-card label="Active" :value="$activeVehicles" tone="success" />
        <x-ui.kpi-card label="In Maintenance" :value="$maintenanceVehicles" tone="warning" />
        <x-ui.kpi-card label="Inactive" :value="$inactiveVehicles" tone="info" />
    </div>

    <section class="saas-card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-5 sm:p-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">Vehicles</h2>
                <p class="mt-0.5 text-xs text-slate-500">Search registration, chassis, engine, brand or model. Narrow results by status and category.</p>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <label class="sr-only" for="vehicle-search">Search vehicles</label>
                <input id="vehicle-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search vehicles…" class="saas-input py-2">
                <label class="sr-only" for="vehicle-status-filter">Filter by status</label>
                <select id="vehicle-status-filter" wire:model.live="statusFilter" class="saas-select py-2">
                    <option value="all">All statuses</option>
                    @foreach ($statuses as $status)<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endforeach
                </select>
                <label class="sr-only" for="vehicle-category-filter">Filter by category</label>
                <select id="vehicle-category-filter" wire:model.live="categoryFilter" class="saas-select py-2">
                    <option value="all">All categories</option>
                    @foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->category_code }} — {{ $category->category_name }}</option>@endforeach
                </select>
            </div>
        </div>

        <div wire:loading wire:target="search,statusFilter,categoryFilter" class="border-b border-slate-100 bg-blue-50/40 px-6 py-2 text-xs font-medium text-[#2563EB]">
            Updating results…
        </div>

        <div class="saas-table-wrap">
            <table class="saas-table min-w-[920px]">
                <thead>
                    <tr>
                        <th class="saas-th">Vehicle</th>
                        <th class="saas-th">Category</th>
                        <th class="saas-th">Mileage</th>
                        <th class="saas-th">Insurance</th>
                        <th class="saas-th">Revenue License</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($vehicles as $vehicle)
                        <tr wire:key="vehicle-{{ $vehicle->id }}" class="transition hover:bg-slate-50/80">
                            <td class="saas-td">
                                <a href="{{ route('admin.vehicles.view', $vehicle) }}" class="font-bold text-[#172554] hover:text-[#2563EB]">
                                    {{ $vehicle->registration_number }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $vehicle->brand }} {{ $vehicle->model }}{{ $vehicle->manufacturing_year ? ' · ' . $vehicle->manufacturing_year : '' }}</p>
                            </td>
                            <td class="saas-td">{{ $vehicle->vehicleCategory ? $vehicle->vehicleCategory->category_code . ' — ' . $vehicle->vehicleCategory->category_name : '—' }}</td>
                            <td class="saas-td tabular-nums">{{ number_format((float) $vehicle->current_mileage, 1) }}</td>
                            <td class="saas-td {{ $vehicle->insurance_expiry_date && $vehicle->insurance_expiry_date->lt(today()) ? 'font-semibold text-red-600' : 'text-slate-600' }}">
                                {{ $vehicle->insurance_expiry_date?->format('d M Y') ?? 'Not recorded' }}
                            </td>
                            <td class="saas-td {{ $vehicle->revenue_license_expiry_date && $vehicle->revenue_license_expiry_date->lt(today()) ? 'font-semibold text-red-600' : 'text-slate-600' }}">
                                {{ $vehicle->revenue_license_expiry_date?->format('d M Y') ?? 'Not recorded' }}
                            </td>
                            <td class="saas-td">
                                <x-ui.badge :variant="$vehicle->status === 'active' ? 'success' : ($vehicle->status === 'maintenance' ? 'warning' : 'neutral')" size="xs">
                                    {{ ucfirst($vehicle->status) }}
                                </x-ui.badge>
                            </td>
                            <td class="saas-td">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.vehicles.view', $vehicle) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-100">View</a>
                                    @can('vehicles.manage')
                                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                        @php($nextStatus = $vehicle->status === 'inactive' ? 'active' : 'inactive')
                                        <button type="button" wire:click="setStatus({{ $vehicle->id }}, '{{ $nextStatus }}')" wire:confirm="Set {{ $vehicle->registration_number }} to {{ $nextStatus }}?" wire:loading.attr="disabled" wire:target="setStatus({{ $vehicle->id }}, '{{ $nextStatus }}')" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer {{ $nextStatus === 'active' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-red-50 text-red-700 hover:bg-red-100' }} disabled:opacity-50">
                                            <span wire:loading.remove wire:target="setStatus({{ $vehicle->id }}, '{{ $nextStatus }}')">Set {{ ucfirst($nextStatus) }}</span>
                                            <span wire:loading wire:target="setStatus({{ $vehicle->id }}, '{{ $nextStatus }}')">Saving…</span>
                                        </button>
                                        <button type="button" wire:click="deleteVehicle({{ $vehicle->id }})" wire:confirm="Delete Record? Are you sure you want to delete vehicle {{ $vehicle->registration_number }}? This action may affect related information." wire:loading.attr="disabled" title="Delete vehicle" aria-label="Delete {{ $vehicle->registration_number }}" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 disabled:opacity-50">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No vehicles found" description="Try changing the search or filters, or register a vehicle." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-6 py-4">{{ $vehicles->links() }}</div>
    </section>
    @error('deleteVehicle') <p role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $message }}</p> @enderror
</div>
