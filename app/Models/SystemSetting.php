<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SystemSetting extends Model
{
    public const FAVICON_PATH = 'school/favicon/favicon-32.png';

    protected $fillable = [
        'school_name', 'logo_path', 'address', 'contact_number', 'email', 'website',
        'timezone', 'currency', 'date_format', 'receipt_prefix', 'student_number_prefix',
        'sms_provider', 'sms_endpoint', 'sms_api_token', 'sms_sender', 'trial_sms_template', 'result_sms_template', 'written_exam_pass_mark',
    ];

    protected function casts(): array { return ['sms_api_token' => 'encrypted', 'written_exam_pass_mark' => 'decimal:2']; }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'school_name' => config('app.name', 'Driving School'),
            'timezone' => 'Asia/Colombo',
            'currency' => 'LKR',
            'date_format' => 'd M Y',
            'receipt_prefix' => 'DS-RCPT',
            'student_number_prefix' => 'DS',
        ]);
    }

    public function hasLogo(): bool
    {
        return is_string($this->logo_path)
            && $this->logo_path !== ''
            && Storage::disk('public')->exists($this->logo_path);
    }

    public function brandingVersion(): string
    {
        return substr(md5((string) $this->logo_path . '|' . ($this->updated_at?->timestamp ?? '0')), 0, 12);
    }

    public function logoUrl(): ?string
    {
        if (! $this->hasLogo()) {
            return null;
        }

        return route('branding.logo', ['v' => $this->brandingVersion()], false);
    }

    public function faviconUrl(): string
    {
        if ($this->hasLogo() || Storage::disk('public')->exists(self::FAVICON_PATH)) {
            return route('branding.favicon', ['v' => $this->brandingVersion()], false);
        }

        return asset('favicon.ico');
    }

    public function faviconMimeType(): string
    {
        if (Storage::disk('public')->exists(self::FAVICON_PATH)) {
            return 'image/png';
        }

        if ($this->hasLogo()) {
            $ext = strtolower(pathinfo((string) $this->logo_path, PATHINFO_EXTENSION));

            return match ($ext) {
                'png' => 'image/png',
                'webp' => 'image/webp',
                'jpg', 'jpeg' => 'image/jpeg',
                default => 'image/png',
            };
        }

        return 'image/x-icon';
    }
}
