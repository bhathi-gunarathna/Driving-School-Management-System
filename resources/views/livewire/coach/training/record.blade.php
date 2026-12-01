<div class="mx-auto max-w-2xl space-y-6">
    <x-ui.page-header
        title="Record Training Session"
        :description="$enrollment->student->full_name . ' · ' . $enrollment->student->student_number . ' · ' . $enrollment->vehicleCategory->category_name"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('coach.dashboard')],
            ['label' => 'Assigned Students', 'url' => route('coach.training.index')],
            ['label' => 'Record Session'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('coach.training.index') }}" class="saas-btn-secondary">Back</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="record" class="saas-card space-y-5 p-5 sm:p-7">
        <div>
            <label for="session-date" class="saas-label">Training date <span class="text-red-500">*</span></label>
            <input id="session-date" type="date" max="{{ now()->toDateString() }}" wire:model="training_date" required class="saas-input py-3">
            @error('training_date')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="session-start" class="saas-label">Start time <span class="font-normal text-slate-400">(optional)</span></label>
                <input id="session-start" type="time" wire:model="start_time" class="saas-input py-3">
                @error('start_time')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="session-end" class="saas-label">End time <span class="font-normal text-slate-400">(optional)</span></label>
                <input id="session-end" type="time" wire:model="end_time" class="saas-input py-3">
                @error('end_time')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="session-duration" class="saas-label">Duration (minutes) <span class="font-normal text-slate-400">(used when times are blank)</span></label>
            <input id="session-duration" type="number" min="1" max="1440" step="1" wire:model="duration_minutes" placeholder="e.g. 60" class="saas-input py-3">
            @error('duration_minutes')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="session-notes" class="saas-label">Notes <span class="font-normal text-slate-400">(optional)</span></label>
            <textarea id="session-notes" rows="4" maxlength="3000" wire:model="notes" placeholder="Skills practiced or remarks..." class="saas-textarea"></textarea>
            @error('notes')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <x-ui.alert variant="warning">
            Recorded sessions are permanent history and cannot be edited or deleted.
        </x-ui.alert>

        <button type="submit" wire:loading.attr="disabled" class="saas-btn-primary w-full py-3.5 text-base">
            <span wire:loading.remove>Save Training Session</span>
            <span wire:loading>Saving…</span>
        </button>
    </form>
</div>
