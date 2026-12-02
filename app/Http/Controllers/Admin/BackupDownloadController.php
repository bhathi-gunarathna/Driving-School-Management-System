<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupDownloadController
{
    public function __invoke(Request $request, Backup $backup): BinaryFileResponse
    {
        abort_unless($request->user()?->hasRole('Owner'), 403);
        abort_unless($backup->verified && $backup->status === 'verified', 404);
        $base = realpath(storage_path('app/private/backups'));
        $file = realpath(storage_path('app/private/'.$backup->path));
        abort_unless($base && $file && str_starts_with($file, $base.DIRECTORY_SEPARATOR) && is_file($file), 404);
        abort_unless(hash_file('sha256', $file) === $backup->sha256, 404);

        AuditLog::create(['user_id' => $request->user()->id, 'user_name' => $request->user()->name, 'action' => 'downloaded', 'module' => 'backups', 'description' => 'Verified database backup downloaded.', 'related_type' => Backup::class, 'related_id' => $backup->id, 'ip_address' => $request->ip(), 'created_at' => now()]);
        return response()->download($file, $backup->filename, ['Content-Type' => 'application/gzip']);
    }
}
