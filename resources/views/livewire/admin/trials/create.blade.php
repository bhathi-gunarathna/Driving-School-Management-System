<div class="mx-auto max-w-3xl space-y-6">
    <x-ui.page-header
        title="Create Trial"
        description="Create a new trial schedule. Past dates are not accepted."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Trials', 'url' => route('admin.trials.index')],
            ['label' => 'Create'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.trials.index') }}" class="saas-btn-secondary">Back to Trials</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="createTrial" class="saas-card space-y-5 p-6">
        <div>
            <label for="trial-date" class="saas-label">Trial date <span class="text-red-500">*</span></label>
            <input id="trial-date" type="date" min="{{ now()->toDateString() }}" wire:model="trial_date" required class="saas-input">
            @error('trial_date')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="trial-time" class="saas-label">Reporting time</label>
                <input id="trial-time" type="time" wire:model="reporting_time" class="saas-input">
                @error('reporting_time')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="trial-location" class="saas-label">Location</label>
                <input id="trial-location" type="text" maxlength="255" wire:model="location" placeholder="e.g. Werahera RMV Ground" class="saas-input">
                @error('location')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="trial-notes" class="saas-label">Notes</label>
            <textarea id="trial-notes" rows="4" maxlength="5000" wire:model="notes" placeholder="Optional instructions for participants or coaches" class="saas-textarea"></textarea>
            @error('notes')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-4 sm:flex-row">
            <a href="{{ route('admin.trials.index') }}" class="saas-btn-secondary">Cancel</a>
            <button type="submit" wire:loading.attr="disabled" class="saas-btn-primary">
                <span wire:loading.remove>Create Trial</span>
                <span wire:loading>Creating…</span>
            </button>
        </div>
    </form>
</div>
