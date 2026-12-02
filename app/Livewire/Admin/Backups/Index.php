<?php

namespace App\Livewire\Admin\Backups;

use App\Models\Backup;
use App\Models\BackupSetting;
use App\Services\DatabaseBackupService;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class Index extends Component
{
    use WithPagination;

    public string $typeFilter = '';
    public string $statusFilter = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public bool $enabled = true;
    public string $time = '23:00';
    public string $timezone = 'Asia/Colombo';
    public int $retentionDays = 30;

    public function mount(): void { $this->authorizeOwner(); $this->loadSettings(); }
    public function updated(string $property): void { $this->resetPage(); }

    private function authorizeOwner(): void { abort_unless(auth()->user()?->hasRole('Owner'), 403); }

    private function loadSettings(): void
    {
        $settings = BackupSetting::current();
        $this->enabled = $settings->enabled; $this->time = $settings->time; $this->timezone = $settings->timezone; $this->retentionDays = $settings->retention_days;
    }

    public function saveSettings(): void
    {
        $this->authorizeOwner();
        $data = $this->validate(['enabled' => ['boolean'], 'time' => ['required', 'date_format:H:i'], 'timezone' => ['required', 'timezone'], 'retentionDays' => ['required', 'integer', 'between:1,365']]);
        BackupSetting::current()->update(['enabled' => $data['enabled'], 'time' => $data['time'], 'timezone' => $data['timezone'], 'retention_days' => $data['retentionDays']]);
        session()->flash('success', 'Backup settings saved.');
    }

    public function createBackup(): void
    {
        $this->authorizeOwner();
        try { app(DatabaseBackupService::class)->create('manual', auth()->user()); session()->flash('success', 'Database backup created and verified.'); }
        catch (Throwable $exception) { session()->flash('error', 'Backup failed. Check database connectivity, storage permissions, and available disk space.'); }
    }

    public function render()
    {
        $this->authorizeOwner();
        $backups = Backup::query()->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->latest()->paginate(15);
        return view('livewire.admin.backups.index', ['backups' => $backups, 'total' => Backup::count(), 'lastSuccess' => Backup::where('status', 'verified')->latest('completed_at')->first(), 'failed' => Backup::where('status', 'failed')->count(), 'storageBytes' => Backup::where('status', 'verified')->sum('size_bytes'), 'settings' => BackupSetting::current()])->layout('layouts.admin');
    }
}
