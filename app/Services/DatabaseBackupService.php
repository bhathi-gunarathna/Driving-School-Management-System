<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Backup;
use App\Models\BackupSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Throwable;

class DatabaseBackupService
{
    public function create(string $type = 'manual', ?User $actor = null): Backup
    {
        $lockPath = storage_path('framework/backup-export.lock');
        if (! is_dir(dirname($lockPath))) mkdir(dirname($lockPath), 0700, true);
        $lock = fopen($lockPath, 'c');
        if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) throw new RuntimeException('Another backup operation is already running.');

        $timestamp = now()->format('Y-m-d-His');
        $filename = 'driving-school-db-'.$timestamp.'-'.bin2hex(random_bytes(3)).'.sql.gz';
        $relativePath = 'backups/'.$filename;
        $absolutePath = storage_path('app/private/'.$relativePath);
        $backup = Backup::create(['user_id' => $actor?->getKey(), 'filename' => $filename, 'path' => $relativePath, 'type' => $type, 'destination' => 'local', 'status' => 'running']);

        try {
            if (! is_dir(dirname($absolutePath)) && ! mkdir(dirname($absolutePath), 0700, true) && ! is_dir(dirname($absolutePath))) {
                throw new RuntimeException('Private backup directory could not be created.');
            }
            $this->writeDump($absolutePath);
            $this->verifyGzipDump($absolutePath);
            $backup->update(['status' => 'verified', 'verified' => true, 'size_bytes' => filesize($absolutePath), 'sha256' => hash_file('sha256', $absolutePath), 'completed_at' => now()]);
            $this->audit($backup, $actor, 'created', 'Database backup created and verified.');
            foreach ($this->owners($actor) as $owner) {
                app(SchoolNotificationService::class)->sendOnce($owner, 'backup:'.$backup->id.':completed', 'Backup completed', 'A local database backup completed and passed integrity verification.', route('admin.backups.index'), 'backup');
            }
            return $backup->refresh();
        } catch (Throwable $exception) {
            if (is_file($absolutePath)) @unlink($absolutePath);
            $backup->update(['status' => 'failed', 'verified' => false, 'error_summary' => 'Backup could not be created. Check database connectivity, storage permissions, and available disk space.']);
            $this->audit($backup, $actor, 'failed', 'Database backup failed.');
            foreach ($this->owners($actor) as $owner) {
                app(SchoolNotificationService::class)->sendOnce($owner, 'backup:'.$backup->id.':failed', 'Backup failed', 'A database backup failed. Review Backup Management for details.', route('admin.backups.index'), 'backup');
            }
            throw $exception;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private function writeDump(string $path): void
    {
        $pdo = DB::connection()->getPdo();
        $driver = DB::connection()->getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) throw new RuntimeException('Database backup supports MySQL, MariaDB, and SQLite connections.');
        $stream = gzopen($path, 'wb6');
        if (! $stream) throw new RuntimeException('Unable to open compressed backup file.');
        try {
            gzwrite($stream, "-- Driving School database backup\n-- Generated: ".now()->toIso8601String()."\nSET FOREIGN_KEY_CHECKS=0;\n");
            if ($driver === 'sqlite') $this->writeSqlite($pdo, $stream);
            else $this->writeMysql($pdo, $stream);
            gzwrite($stream, "SET FOREIGN_KEY_CHECKS=1;\n");
        } finally { gzclose($stream); }
    }

    private function writeMysql(\PDO $pdo, mixed $stream): void
    {
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $pdo->beginTransaction();
        try {
            $tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\'')->fetchAll(\PDO::FETCH_NUM);
            foreach ($tables as [$table]) {
                $quoted = '`'.str_replace('`', '``', $table).'`';
                $create = $pdo->query("SHOW CREATE TABLE {$quoted}")->fetch(\PDO::FETCH_NUM)[1] ?? null;
                if (! $create) continue;
                gzwrite($stream, "\nDROP TABLE IF EXISTS {$quoted};\n{$create};\n");
                $columns = $pdo->query("SHOW COLUMNS FROM {$quoted}")->fetchAll(\PDO::FETCH_COLUMN);
                $columnSql = implode(', ', array_map(fn ($column) => '`'.str_replace('`', '``', $column).'`', $columns));
                $lastId = 0;
                do {
                    $rows = $pdo->query("SELECT * FROM {$quoted} LIMIT 500 OFFSET ".(int) $lastId)->fetchAll(\PDO::FETCH_ASSOC);
                    foreach ($rows as $row) {
                        $values = array_map(fn ($value) => $value === null ? 'NULL' : $pdo->quote((string) $value), array_values($row));
                        gzwrite($stream, "INSERT INTO {$quoted} ({$columnSql}) VALUES (".implode(', ', $values).");\n");
                    }
                    $count = count($rows); $lastId += $count;
                } while ($count === 500);
            }
            $pdo->commit();
        } catch (Throwable $exception) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $exception; }
    }

    private function writeSqlite(\PDO $pdo, mixed $stream): void
    {
        $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($tables as $table) {
            $name = $table['name']; $quoted = '"'.str_replace('"', '""', $name).'"';
            gzwrite($stream, "\nDROP TABLE IF EXISTS {$quoted};\n".$table['sql'].";\n");
            $offset = 0;
            do {
                $rows = $pdo->query("SELECT * FROM {$quoted} LIMIT 500 OFFSET ".(int) $offset)->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $values = array_map(fn ($value) => $value === null ? 'NULL' : $pdo->quote((string) $value), array_values($row));
                    gzwrite($stream, 'INSERT INTO '.$quoted.' VALUES ('.implode(', ', $values).");\n");
                }
                $count = count($rows); $offset += $count;
            } while ($count === 500);
        }
    }

    private function verifyGzipDump(string $path): void
    {
        if (! is_file($path) || filesize($path) < 40 || ! hash_file('sha256', $path)) throw new RuntimeException('Generated backup is empty or unreadable.');
        $stream = gzopen($path, 'rb'); $head = $stream ? gzread($stream, 4096) : false;
        if ($stream) gzclose($stream);
        if (! is_string($head) || ! str_contains($head, 'Driving School database backup') || ! str_contains($head, 'SET FOREIGN_KEY_CHECKS=0')) throw new RuntimeException('Generated backup failed structural verification.');
        $reader = gzopen($path, 'rb');
        if (! $reader) throw new RuntimeException('Generated GZIP file cannot be opened.');
        while (! gzeof($reader)) { if (gzread($reader, 1024 * 1024) === false) { gzclose($reader); throw new RuntimeException('Generated GZIP file failed integrity verification.'); } }
        gzclose($reader);
    }

    public function retain(): int
    {
        $cutoff = now()->subDays(BackupSetting::current()->retention_days);
        $expired = Backup::query()->where('status', 'verified')->where('created_at', '<', $cutoff)->get();
        $deleted = 0;
        foreach ($expired as $backup) {
            $base = realpath(storage_path('app/private/backups'));
            $fullPath = realpath(storage_path('app/private/'.$backup->path));
            if (! $base || ! $fullPath || ! str_starts_with($fullPath, $base.DIRECTORY_SEPARATOR)) continue;
            if (is_file($fullPath) && ! @unlink($fullPath)) continue;
            $backup->delete(); $deleted++;
        }
        return $deleted;
    }

    private function audit(Backup $backup, ?User $actor, string $action, string $description): void
    {
        AuditLog::create(['user_id' => $actor?->getKey(), 'user_name' => $actor?->name ?? 'Scheduler', 'action' => $action, 'module' => 'backups', 'description' => $description, 'related_type' => Backup::class, 'related_id' => $backup->id, 'ip_address' => request()?->ip(), 'created_at' => now()]);
    }

    private function owners(?User $actor): iterable
    {
        $owners = User::query()->whereHas('roles', fn ($query) => $query->where('name', 'Owner')->where('guard_name', 'web'))->get();
        if ($actor && ! $owners->contains(fn (User $owner) => $owner->is($actor))) $owners->push($actor);
        return $owners;
    }
}
