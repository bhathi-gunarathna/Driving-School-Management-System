<div class="space-y-6">
    <x-ui.page-header
        title="Vehicle Document Expiry"
        description="Track insurance and revenue license expiry dates across the fleet."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Vehicles', 'url' => route('admin.vehicles.index')],
            ['label' => 'Document Expiry'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.vehicles.notifications') }}" class="saas-btn-secondary">Notification History</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Document expiry status">
        @foreach(['all' => 'All Documents', 'expiring' => 'Expiring Soon', 'expired' => 'Expired', 'valid' => 'Valid Documents'] as $filter => $label)
            <button type="button" wire:click="$set('expiryFilter', '{{ $filter }}')" role="tab" aria-selected="{{ $expiryFilter === $filter ? 'true' : 'false' }}" class="rounded-xl px-4 py-2 text-xs font-semibold transition cursor-pointer {{ $expiryFilter === $filter ? 'bg-[#172554] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">{{ $label }}</button>
        @endforeach
    </div>

    <section class="saas-card p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div>
                <label class="saas-label">Vehicle registration</label>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search registration number..." class="saas-input py-2">
            </div>
            <div>
                <label class="saas-label">Document type</label>
                <select wire:model.live="documentType" class="saas-select py-2">
                    <option value="all">All document types</option>
                    <option value="insurance">Insurance</option>
                    <option value="revenue_license">Revenue license</option>
                </select>
            </div>
            <div>
                <label class="saas-label">Expiry date from</label>
                <input type="date" wire:model.live="dateFrom" class="saas-input py-2">
                @error('dateFrom')<span class="saas-error">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="saas-label">Expiry date to</label>
                <input type="date" wire:model.live="dateTo" class="saas-input py-2">
                @error('dateTo')<span class="saas-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div wire:loading class="mt-3 text-xs font-medium text-[#2563EB]">Updating vehicle documents…</div>
    </section>

    <section class="saas-card overflow-hidden">
        <div class="saas-table-wrap">
            <table class="saas-table">
                <thead>
                    <tr>
                        <th class="saas-th">Vehicle</th>
                        <th class="saas-th">Document</th>
                        <th class="saas-th">Expiry date</th>
                        <th class="saas-th">Remaining / overdue</th>
                        <th class="saas-th">Status</th>
                        <th class="saas-th text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $document)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="saas-td font-bold text-[#172554]">{{ $document->registration_number }}</td>
                            <td class="saas-td">{{ $document->document_type === 'revenue_license' ? 'Revenue License' : 'Insurance' }}</td>
                            <td class="saas-td">{{ \Illuminate\Support\Carbon::parse($document->expiry_date)->format(config('school.date_format', 'd M Y')) }}</td>
                            <td class="saas-td">
                                @if($document->days_remaining < 0)
                                    {{ abs($document->days_remaining) }} {{ abs($document->days_remaining) === 1 ? 'day' : 'days' }} overdue
                                @elseif($document->days_remaining === 0)
                                    Due today
                                @else
                                    {{ $document->days_remaining }} {{ $document->days_remaining === 1 ? 'day' : 'days' }} remaining
                                @endif
                            </td>
                            <td class="saas-td">
                                @if($document->days_remaining < 0)
                                    <x-ui.badge variant="danger" size="xs">Expired</x-ui.badge>
                                @elseif($document->days_remaining <= 30)
                                    <x-ui.badge variant="warning" size="xs">Expiring soon</x-ui.badge>
                                @else
                                    <x-ui.badge variant="success" size="xs">Valid</x-ui.badge>
                                @endif
                            </td>
                            <td class="saas-td text-right">
                                <a href="{{ route('admin.vehicles.view', $document->vehicle_id) }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View vehicle</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-ui.empty-state title="No vehicle documents match these filters" description="Try clearing the date range or status filter." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $documents->links() }}</div>
    </section>
</div>
