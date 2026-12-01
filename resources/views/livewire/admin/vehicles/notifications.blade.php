<div class="mx-auto max-w-6xl space-y-6">
    <x-ui.page-header
        title="Vehicle Expiry Notification History"
        description="Sent reminders and expiry alerts for insurance and revenue licenses."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Vehicles', 'url' => route('admin.vehicles.index')],
            ['label' => 'Document Expiry', 'url' => route('admin.vehicles.expiry')],
            ['label' => 'Notification History'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.vehicles.expiry') }}" class="saas-btn-secondary">Back to Document Expiry</a>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="saas-card overflow-hidden">
        <div class="saas-table-wrap">
            <table class="saas-table">
                <thead>
                    <tr>
                        <th class="saas-th">Notification</th>
                        <th class="saas-th">Vehicle</th>
                        <th class="saas-th">Document</th>
                        <th class="saas-th">Alert type</th>
                        <th class="saas-th">Sent</th>
                        <th class="saas-th">Read status</th>
                        <th class="saas-th text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($notifications as $notification)
                        @php($data = $notification->data)
                        <tr class="{{ $notification->read_at ? '' : 'bg-blue-50/40' }}">
                            <td class="saas-td min-w-56">
                                <p class="font-semibold text-slate-900">{{ $data['title'] ?? 'Vehicle document alert' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $data['message'] ?? '' }}</p>
                            </td>
                            <td class="saas-td font-bold text-[#172554]">{{ $data['registration_number'] ?? '—' }}</td>
                            <td class="saas-td">{{ ($data['document_type'] ?? '') === 'revenue_license' ? 'Revenue License' : (($data['document_type'] ?? '') === 'insurance' ? 'Insurance' : '—') }}</td>
                            <td class="saas-td">
                                @if(($data['alert_type'] ?? '') === 'expired')
                                    Expired alert
                                @elseif(isset($data['alert_type']))
                                    {{ $data['alert_type'] }}-day reminder
                                @else
                                    —
                                @endif
                            </td>
                            <td class="saas-td text-slate-500">{{ $notification->created_at?->format(config('school.date_format', 'd M Y').' H:i') }}</td>
                            <td class="saas-td">
                                @if($notification->read_at)
                                    <x-ui.badge variant="neutral" size="xs">Read</x-ui.badge>
                                @else
                                    <x-ui.badge variant="blue" size="xs">Unread</x-ui.badge>
                                @endif
                            </td>
                            <td class="saas-td text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if(!empty($data['url']))
                                        <a href="{{ $data['url'] }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Open</a>
                                    @endif
                                    @unless($notification->read_at)
                                        <button type="button" wire:click="markAsRead('{{ $notification->id }}')" wire:loading.attr="disabled" class="text-xs font-semibold text-slate-600 hover:text-slate-900 cursor-pointer">
                                            Mark read
                                        </button>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state title="No vehicle expiry notifications" description="No vehicle expiry notifications have been sent yet." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $notifications->links() }}</div>
    </section>
</div>
