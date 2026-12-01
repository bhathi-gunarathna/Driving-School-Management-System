<?php

namespace App\Livewire\Admin\Payments;

use App\Models\StudentPayment;
use App\Models\SystemSetting;
use App\Support\Money;
use Livewire\Component;

class Receipt extends Component
{
    public StudentPayment $payment;

    public function mount(StudentPayment $payment): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('payments.view'), 403);
        $this->payment = $payment->load(['student', 'paymentPlan', 'receivedBy']);
    }

    public function render()
    {
        $previousCents = StudentPayment::where('payment_plan_id', $this->payment->payment_plan_id)
            ->where('id', '<', $this->payment->getKey())->get(['amount'])
            ->sum(fn (StudentPayment $p) => Money::toCents((string) $p->amount));
        $currentCents = Money::toCents((string) $this->payment->amount);
        $agreedCents = Money::toCents((string) $this->payment->paymentPlan->total_agreed_fee);

        $balanceBeforeCents = max(0, $agreedCents - $previousCents);
        $balanceAfterCents = max(0, $agreedCents - $previousCents - $currentCents);

        return view('livewire.admin.payments.receipt', [
            'previousPayments' => Money::fromCents($previousCents),
            'balanceBefore' => Money::fromCents($balanceBeforeCents),
            'balanceAfter' => Money::fromCents($balanceAfterCents),
            'isPaidInFull' => $balanceAfterCents === 0,
            'schoolSettings' => SystemSetting::current(),
        ])->layout('layouts.admin')->title('Payment Receipt - ' . $this->payment->receipt_number);
    }
}
