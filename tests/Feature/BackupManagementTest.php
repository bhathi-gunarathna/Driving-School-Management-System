<?php

namespace Tests\Feature;

use App\Models\Backup;
use App\Models\User;
use App\Services\DatabaseBackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BackupManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_backup_contains_database_schema_and_records_and_is_verified(): void
    {
        Schema::create('backup_probe', function (Blueprint $table): void { $table->id(); $table->string('value'); });
        DB::table('backup_probe')->insert(['value' => 'retained-row']);

        $backup = app(DatabaseBackupService::class)->create();
        $path = storage_path('app/private/'.$backup->path);
        $sql = gzdecode(file_get_contents($path));

        $this->assertSame('verified', $backup->status);
        $this->assertTrue($backup->verified);
        $this->assertSame(hash_file('sha256', $path), $backup->sha256);
        $this->assertStringContainsString('CREATE TABLE "backup_probe"', $sql);
        $this->assertStringContainsString("'retained-row'", $sql);
        @unlink($path);
    }

    public function test_backup_page_is_owner_only_and_download_requires_owner(): void
    {
        $ownerRole = Role::findOrCreate('Owner', 'web');
        $coachRole = Role::findOrCreate('Coach', 'web');
        $owner = User::factory()->create(); $owner->assignRole($ownerRole);
        $coach = User::factory()->create(); $coach->assignRole($coachRole);

        $this->actingAs($coach)->get(route('admin.backups.index'))->assertForbidden();
        $backupDirectory = storage_path('app/private/backups');
        if (! is_dir($backupDirectory)) mkdir($backupDirectory, 0700, true);
        $filename = 'download-check.sql.gz'; $relativePath = 'backups/'.$filename; $contents = gzencode('-- verified backup');
        file_put_contents($backupDirectory.'/'.$filename, $contents);
        $backup = Backup::create(['filename' => $filename, 'path' => $relativePath, 'type' => 'manual', 'destination' => 'local', 'status' => 'verified', 'size_bytes' => strlen($contents), 'sha256' => hash('sha256', $contents), 'verified' => true, 'completed_at' => now()]);
        $this->actingAs($coach)->get(route('admin.backups.download', $backup))->assertForbidden();
        $this->actingAs($owner)->get(route('admin.backups.download', $backup))->assertOk();
        @unlink($backupDirectory.'/'.$filename);
        $this->actingAs($owner)->get(route('admin.backups.index'))->assertOk()->assertSee('Backup Management');
    }

    public function test_backup_page_can_filter_and_update_schedule_settings(): void
    {
        $owner = User::factory()->create(); $owner->assignRole(Role::findOrCreate('Owner', 'web'));
        $this->actingAs($owner);
        Livewire::test(\App\Livewire\Admin\Backups\Index::class)
            ->set('enabled', false)->set('time', '22:15')->set('timezone', 'Asia/Colombo')->set('retentionDays', 21)
            ->call('saveSettings')->assertHasNoErrors();
        $this->assertDatabaseHas('backup_settings', ['enabled' => false, 'time' => '22:15', 'retention_days' => 21]);
    }
}
