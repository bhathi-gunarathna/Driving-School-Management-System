<div class="mx-auto max-w-4xl space-y-6">
    <x-ui.page-header
        title="Notifications"
        description="Updates and alerts relevant to your account and daily operations."
    >
        <x-slot:actions>
            <button type="button" wire:click="markAllAsRead" wire:loading.attr="disabled" class="saas-btn-secondary">
                <span wire:loading.remove wire:target="markAllAsRead">Mark all as read</span>
                <span wire:loading wire:target="markAllAsRead">Updating…</span>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="saas-card overflow-hidden divide-y divide-slate-100">
        @forelse($notifications as $notification)
            @php($data = $notification->data)
            @php($category = $data['category'] ?? 'general')
            <article class="flex flex-col gap-3 p-5 transition hover:bg-slate-50/70 sm:flex-row sm:items-start sm:justify-between {{ $notification->read_at ? '' : 'bg-blue-50/50' }}">
                <a href="{{ $data['url'] ?? route('notifications.index') }}" wire:click="markAsRead('{{ $notification->id }}')" class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-bold text-slate-900">{{ $data['title'] ?? 'Notification' }}</h2>
                        @unless($notification->read_at)
                            <x-ui.badge variant="blue" size="xs">New</x-ui.badge>
                        @endunless
                        @if($category !== 'general')
                            <x-ui.badge variant="neutral" size="xs">{{ ucfirst($category) }}</x-ui.badge>
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-slate-600">{{ $data['message'] ?? '' }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at?->format('d M Y H:i') }}</p>
                </a>
                @unless($notification->read_at)
                    <button type="button" wire:click="markAsRead('{{ $notification->id }}')" class="self-start rounded-lg border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#2563EB] hover:bg-blue-50 cursor-pointer">
                        Mark read
                    </button>
                @endunless
            </article>
        @empty
            <x-ui.empty-state title="You have no notifications" description="Alerts for vehicle documents, trials, training, and payments will appear here." />
        @endforelse

        @if($notifications->hasPages())
            <div class="p-5">{{ $notifications->links() }}</div>
        @endif
    </section>
</div>
