<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\BackupSetting;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('school:send-notifications')->everyMinute()->withoutOverlapping();
Schedule::command('backup:run')->everyMinute()->withoutOverlapping(1440)->when(function (): bool {
    $settings = BackupSetting::current();
    return $settings->enabled && now($settings->timezone)->format('H:i') === $settings->time;
});
