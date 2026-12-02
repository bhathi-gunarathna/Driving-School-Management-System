<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupSetting extends Model
{
    protected $fillable = ['enabled', 'time', 'timezone', 'retention_days'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'retention_days' => 'integer'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['enabled' => true, 'time' => '23:00', 'timezone' => 'Asia/Colombo', 'retention_days' => 30]);
    }
}
