<?php

namespace App\Livewire\Admin\Trials;

use App\Models\Trial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public string $search = '';
    public string $statusFilter = '';
    public string $dateFilter = '';
    public ?int $editingId = null;
    public string $trialDate = '';
    public string $reportingTime = '';
    public string $location = '';
    public string $notes = '';

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('trials.view'), 403);
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedStatusFilter(): void { $this->resetPage(); }
    public function updatedDateFilter(): void { $this->resetPage(); }

    public function editTrial(int $trialId): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('trials.manage'), 403);
        $trial = Trial::query()->findOrFail($trialId);
        $this->editingId = $trial->getKey();
        $this->trialDate = $trial->trial_date->format('Y-m-d');
        $this->reportingTime = $trial->reporting_time ? substr($trial->reporting_time, 0, 5) : '';
        $this->location = $trial->location ?? '';
        $this->notes = $trial->notes ?? '';
        $this->resetValidation();
    }

    public function saveTrial(): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('trials.manage'), 403);
        $validated = $this->validate([
            'editingId' => ['required', 'integer', 'exists:trials,id'],
            'trialDate' => ['required', 'date'],
            'reportingTime' => ['nullable', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        DB::transaction(function () use ($validated): void {
            $trial = Trial::query()->lockForUpdate()->findOrFail($validated['editingId']);
            $trial->update([
                'trial_date' => $validated['trialDate'],
                'reporting_time' => $validated['reportingTime'] ?: null,
                'location' => trim($validated['location'] ?? '') ?: null,
                'notes' => trim($validated['notes'] ?? '') ?: null,
            ]);
        });
        $this->cancelEdit();
        session()->flash('success', 'Trial details updated.');
    }

    public function cancelEdit(): void
    {
        $this->reset('editingId', 'trialDate', 'reportingTime', 'location', 'notes');
        $this->resetValidation();
    }

    public function deleteTrial(int $trialId): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('trials.manage'), 403);
        $this->resetValidation('deleteTrial');
        DB::transaction(function () use ($trialId): void {
            $trial = Trial::query()->lockForUpdate()->findOrFail($trialId);
            if ($trial->participants()->exists()) {
                $this->addError('deleteTrial', 'This trial has participant or result history and cannot be deleted. Mark it cancelled to preserve the record.');
                return;
            }
            $trial->delete();
        });
        if (! $this->getErrorBag()->has('deleteTrial')) session()->flash('success', 'Trial deleted.');
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('trials.view'), 403);
        $query = Trial::query()->withCount('participants')
            ->when(trim($this->search) !== '', fn (Builder $q) => $q->where(fn (Builder $sub) => $sub->where('trial_number', 'like', '%'.trim($this->search).'%')->orWhere('location', 'like', '%'.trim($this->search).'%')))
            ->when($this->statusFilter === 'upcoming', fn (Builder $q) => $q->upcoming())
            ->when(in_array($this->statusFilter, [Trial::STATUS_COMPLETED, Trial::STATUS_CANCELLED], true), fn (Builder $q) => $q->where('status', $this->statusFilter))
            ->when($this->dateFilter !== '', fn (Builder $q) => $q->whereDate('trial_date', $this->dateFilter))
            ->orderByDesc('trial_date')->orderByDesc('id');

        return view('livewire.admin.trials.index', [
            'trials' => $query->paginate(10),
            'upcomingCount' => Trial::upcoming()->count(),
            'completedCount' => Trial::where('status', Trial::STATUS_COMPLETED)->count(),
            'participantCount' => \App\Models\TrialParticipant::count(),
        ])->layout('layouts.admin');
    }
}
