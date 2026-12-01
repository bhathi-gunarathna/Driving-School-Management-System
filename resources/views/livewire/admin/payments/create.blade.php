<div class="mx-auto max-w-3xl space-y-6">
    <x-ui.page-header
        title="Record Payment"
        :description="$student->full_name . ' · ' . $student->student_number"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Payments', 'url' => route('admin.payments.index')],
            ['label' => $student->full_name, 'url' => route('admin.students.view', $student)],
            ['label' => 'Record Payment'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.view', $student) }}" class="saas-btn-secondary">Back to Profile</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.kpi-card label="Agreed Fee" :value="number_format((float) $plan->total_agreed_fee, 2)" tone="navy" />
        <x-ui.kpi-card label="Received" :value="number_format((float) $plan->total_amount_paid, 2)" tone="success" />
        <x-ui.kpi-card label="Outstanding" :value="number_format((float) $plan->outstanding_balance, 2)" tone="warning" />
    </div>

    <form wire:submit="record" class="saas-card space-y-5 p-6">
        <div>
            <label for="payment-amount" class="saas-label">Amount received <span class="text-red-500">*</span></label>
            <input id="payment-amount" type="number" min="0.01" max="{{ $plan->outstanding_balance }}" step="0.01" wire:model="amount" required class="saas-input text-base font-semibold">
            <p class="mt-1.5 text-xs text-slate-500">Cannot exceed {{ number_format((float) $plan->outstanding_balance, 2) }} outstanding.</p>
            @error('amount')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="payment-date" class="saas-label">Payment date <span class="text-red-500">*</span></label>
                <input id="payment-date" type="date" max="{{ now()->toDateString() }}" wire:model="payment_date" required class="saas-input">
                @error('payment_date')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="payment-method" class="saas-label">Payment method <span class="text-red-500">*</span></label>
                <select id="payment-method" wire:model="payment_method" class="saas-select">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank transfer</option>
                    <option value="card">Card</option>
                    <option value="other">Other</option>
                </select>
                @error('payment_method')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="payment-reference" class="saas-label">Reference number <span class="font-normal text-slate-400">(optional)</span></label>
            <input id="payment-reference" type="text" maxlength="100" wire:model="reference_number" class="saas-input" placeholder="e.g. Bank slip or transaction ID">
            @error('reference_number')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="payment-notes" class="saas-label">Notes <span class="font-normal text-slate-400">(optional)</span></label>
            <textarea id="payment-notes" rows="3" maxlength="2000" wire:model="notes" class="saas-textarea" placeholder="Optional remarks for this payment"></textarea>
            @error('notes')<p class="saas-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-4 sm:flex-row">
            <a href="{{ route('admin.students.view', $student) }}" class="saas-btn-secondary">Cancel</a>
            <button type="submit" wire:loading.attr="disabled" class="saas-btn-primary">
                <span wire:loading.remove>Record Payment</span>
                <span wire:loading>Recording…</span>
            </button>
        </div>
    </form>
</div>
