<?php

namespace App\Livewire\Admin\Settings;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

class Edit extends Component
{
    use WithFileUploads;

    public string $school_name = '';
    public string $address = '';
    public string $contact_number = '';
    public string $email = '';
    public string $website = '';
    public string $timezone = 'Asia/Colombo';
    public string $currency = 'LKR';
    public string $date_format = 'd M Y';
    public string $receipt_prefix = 'DS-RCPT';
    public string $student_number_prefix = 'DS';
    public string $sms_provider = '';
    public string $sms_endpoint = '';
    public string $sms_api_token = '';
    public string $sms_sender = '';
    public string $trial_sms_template = '';
    public string $result_sms_template = '';
    public string $written_exam_pass_mark = '';
    public string $sms_test_phone = '';
    public ?TemporaryUploadedFile $logo = null;

    public function mount(): void
    {
        $this->authorizeSettings();
        $settings = SystemSetting::current();
        foreach (['school_name', 'address', 'contact_number', 'email', 'website', 'timezone', 'currency', 'date_format', 'receipt_prefix', 'student_number_prefix', 'sms_provider', 'sms_endpoint', 'sms_sender', 'trial_sms_template', 'result_sms_template', 'written_exam_pass_mark'] as $field) {
            $this->{$field} = (string) ($settings->{$field} ?? '');
        }
        // Keep the decrypted credential out of Livewire's client-side state.
        $this->sms_api_token = '';
    }

    private function authorizeSettings(): void
    {
        $user = auth()->user();
        abort_unless($user?->hasRole('Owner') && $user->can('settings.manage'), 403);
    }

    protected function rules(): array
    {
        return [
            'school_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:3000'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'timezone' => ['required', 'timezone'],
            'currency' => ['required', 'regex:/^[A-Z]{3}$/'],
            'date_format' => ['required', 'in:d M Y,Y-m-d,m/d/Y,d/m/Y'],
            'receipt_prefix' => ['required', 'alpha_dash', 'max:30'],
            'student_number_prefix' => ['required', 'alpha_dash', 'max:20'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sms_provider' => ['nullable', 'string', 'max:40'],
            'sms_endpoint' => ['nullable', 'url', 'max:500'],
            'sms_api_token' => ['nullable', 'string', 'max:4000'],
            'sms_sender' => ['nullable', 'string', 'max:40'],
            'trial_sms_template' => ['nullable', 'string', 'max:1600'],
            'result_sms_template' => ['nullable', 'string', 'max:1600'],
            'written_exam_pass_mark' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function saveSettings(): void
    {
        $this->authorizeSettings();
        $data = $this->validate();
        if ($data['sms_api_token'] === '') unset($data['sms_api_token']);
        $uploadedPath = null;
        if ($this->logo) {
            $uploadedPath = $this->logo->store('school/logo', 'public');
            if (! is_string($uploadedPath)) {
                $this->addError('logo', 'The logo could not be saved. Please try again.');
                return;
            }
        }

        try {
            DB::transaction(function () use ($data, $uploadedPath): void {
                $settings = SystemSetting::query()->first() ?? new SystemSetting();
                $settings->fill(collect($data)->except('logo')->all());
                if ($uploadedPath) {
                    $settings->logo_path = $uploadedPath;
                }
                $settings->save();
            });

            if ($uploadedPath) {
                $this->generateFaviconFromLogo($uploadedPath);
            }
        } catch (Throwable $exception) {
            if ($uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }

        session()->flash('success', 'System settings have been updated.');
        $this->redirectRoute('admin.settings.edit');
    }

    public function testSms(): void
    {
        $this->authorizeSettings();
        $this->validate(['sms_test_phone' => ['required', 'string', 'max:30']]);
        $settings = SystemSetting::current();
        if (! $settings->sms_endpoint || ! $settings->sms_api_token) {
            $this->addError('sms_test_phone', 'Save a provider endpoint and API token first.');
            return;
        }
        try {
            $response = \Illuminate\Support\Facades\Http::withToken($settings->sms_api_token)->timeout(20)->post($settings->sms_endpoint, [
                'to' => $this->sms_test_phone, 'message' => 'SMS gateway test from '.($settings->school_name ?: config('app.name')), 'sender' => $settings->sms_sender,
            ]);
            if (! $response->successful()) throw new \RuntimeException('Gateway returned HTTP '.$response->status());
            session()->flash('success', 'Test request accepted by the SMS gateway. Check the destination phone and provider delivery report.');
        } catch (\Throwable $exception) {
            report($exception);
            $this->addError('sms_test_phone', 'Gateway request failed: '.$exception->getMessage());
        }
    }

    private function generateFaviconFromLogo(string $logoPath): void
    {
        if (! extension_loaded('gd')) {
            return;
        }

        $disk = Storage::disk('public');
        $raw = $disk->get($logoPath);
        if (! is_string($raw) || $raw === '') {
            return;
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return;
        }

        $srcW = imagesx($source);
        $srcH = imagesy($source);
        if ($srcW < 1 || $srcH < 1) {
            imagedestroy($source);
            return;
        }

        $size = 32;
        $canvas = imagecreatetruecolor($size, $size);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $size, $size, $transparent);

        $scale = min($size / $srcW, $size / $srcH);
        $destW = max(1, (int) round($srcW * $scale));
        $destH = max(1, (int) round($srcH * $scale));
        $destX = (int) floor(($size - $destW) / 2);
        $destY = (int) floor(($size - $destH) / 2);

        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, $destX, $destY, 0, 0, $destW, $destH, $srcW, $srcH);

        ob_start();
        imagepng($canvas);
        $pngData = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if (is_string($pngData) && $pngData !== '') {
            $disk->put(SystemSetting::FAVICON_PATH, $pngData);
        }
    }

    public function render()
    {
        $this->authorizeSettings();
        return view('livewire.admin.settings.edit', [
            'settings' => SystemSetting::current(),
            'timezones' => timezone_identifiers_list(),
        ])->layout('layouts.admin');
    }
}
