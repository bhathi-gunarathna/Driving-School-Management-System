<?php

namespace App\Console\Commands;

use App\Models\BackupSetting;
use App\Models\Backup;
use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;
use Throwable;

class RunDatabaseBackup extends Command
{
    protected $signature = 'backup:run {--retention : Apply retention after backup}';
    protected $description = 'Create a verified local database backup';

    public function handle(DatabaseBackupService $backups): int
    {
        if (! $this->option('retention') && ! BackupSetting::current()->enabled) return self::SUCCESS;
        try {
            if (! $this->option('retention')) {
                $settings = BackupSetting::current();
                if (Backup::query()->where('type', 'automatic')->where('status', 'verified')->whereBetween('created_at', [now($settings->timezone)->startOfDay()->setTimezone(config('app.timezone')), now($settings->timezone)->endOfDay()->setTimezone(config('app.timezone'))])->exists()) return self::SUCCESS;
                $backups->create('automatic');
            }
            $backups->retain();
            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('Database backup failed. Check database connectivity, storage permissions, and available disk space.');
            return self::FAILURE;
        }
    }
}
