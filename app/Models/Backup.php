<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $fillable = ['user_id', 'filename', 'path', 'type', 'destination', 'status', 'size_bytes', 'sha256', 'verified', 'error_summary', 'completed_at'];

    protected function casts(): array
    {
        return ['verified' => 'boolean', 'completed_at' => 'datetime'];
    }
}
