<div class="space-y-6">
    <x-ui.page-header title="Backup Management" description="Create and monitor private database backups." />
    @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if(session('error'))<div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>@endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Total Backups', $total], ['Last Successful Backup', $lastSuccess?->completed_at?->format('d M Y H:i') ?? 'Never'], ['Local Backup Storage', number_format($storageBytes / 1048576, 2).' MB'], ['Failed Backups', $failed]] as [$label, $value])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-xl font-bold text-slate-900">{{ $value }}</p></div>
        @endforeach
    </div>
    <div class="flex flex-wrap gap-3">
        <button wire:click="createBackup" wire:confirm="Create a new database backup now?" wire:loading.attr="disabled" class="saas-btn-primary">Create Backup Now</button>
        <a href="#backup-settings" class="saas-btn-secondary">Backup Settings</a>
        <span class="self-center text-sm text-amber-700">TeraBox Not Configured</span>
    </div>
    <section class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-semibold text-slate-900">Backup History</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <select wire:model.live="typeFilter" class="saas-input"><option value="">All types</option><option value="manual">Manual</option><option value="automatic">Automatic</option></select>
            <select wire:model.live="statusFilter" class="saas-input"><option value="">All statuses</option><option value="verified">Verified</option><option value="failed">Failed</option><option value="running">Running</option></select>
            <input type="date" wire:model.live="dateFrom" class="saas-input" aria-label="From date"><input type="date" wire:model.live="dateTo" class="saas-input" aria-label="To date">
        </div>
        <div class="mt-5 overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr class="border-b text-xs uppercase text-slate-500"><th class="p-3">Filename</th><th class="p-3">Type</th><th class="p-3">Created</th><th class="p-3">Size</th><th class="p-3">Destination</th><th class="p-3">Status</th><th class="p-3">Action</th></tr></thead><tbody>
            @forelse($backups as $backup)<tr class="border-b border-slate-100"><td class="p-3"><span class="font-medium">{{ $backup->filename }}</span>@if($backup->error_summary)<p class="mt-1 text-xs text-red-600">{{ $backup->error_summary }}</p>@endif</td><td class="p-3 capitalize">{{ $backup->type }}</td><td class="p-3">{{ $backup->created_at->format('d M Y H:i') }}</td><td class="p-3">{{ $backup->size_bytes ? number_format($backup->size_bytes / 1048576, 2).' MB' : '—' }}</td><td class="p-3 capitalize">{{ $backup->destination }}</td><td class="p-3"><x-ui.badge variant="{{ $backup->status === 'verified' ? 'success' : ($backup->status === 'failed' ? 'danger' : 'neutral') }}">{{ $backup->status }}</x-ui.badge></td><td class="p-3">@if($backup->verified)<a class="text-blue-700 underline" href="{{ route('admin.backups.download', $backup) }}">Download</a>@else—@endif</td></tr>
            @empty<tr><td colspan="7" class="p-8 text-center text-slate-500">No backups yet. Create a backup to get started.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $backups->links() }}</div>
    </section>
    <section id="backup-settings" class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-semibold text-slate-900">Automatic Backup Settings</h2>
        <form wire:submit="saveSettings" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="enabled"> Enable daily backups</label>
            <label class="text-sm">Backup time<input type="time" wire:model="time" class="saas-input mt-1"></label>
            <label class="text-sm">Timezone<input type="text" wire:model="timezone" class="saas-input mt-1"></label>
            <label class="text-sm">Retention days<input type="number" min="1" max="365" wire:model="retentionDays" class="saas-input mt-1"></label>
            <button class="saas-btn-secondary sm:col-span-2 lg:col-span-4">Save Settings</button>
        </form>
        <p class="mt-3 text-xs text-slate-500">Backups are stored under private application storage and are not publicly served. TeraBox uploads and automated database restoration are not enabled.</p>
    </section>
</div>
