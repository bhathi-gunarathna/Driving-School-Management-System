<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class BrandingController extends Controller
{
    public function logo(): Response
    {
        $settings = SystemSetting::current();

        if (! $settings->hasLogo()) {
            abort(404);
        }

        return $this->servePublicFile((string) $settings->logo_path);
    }

    public function favicon(): Response
    {
        $settings = SystemSetting::current();
        $disk = Storage::disk('public');

        if ($settings->hasLogo() && $disk->exists(SystemSetting::FAVICON_PATH)) {
            return $this->servePublicFile(SystemSetting::FAVICON_PATH, 'image/png');
        }

        if ($settings->hasLogo()) {
            return $this->servePublicFile((string) $settings->logo_path);
        }

        $defaultFavicon = public_path('favicon.ico');
        if (is_file($defaultFavicon)) {
            return response()->file($defaultFavicon, [
                'Content-Type' => 'image/x-icon',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        abort(404);
    }

    private function servePublicFile(string $path, ?string $forcedMimeType = null): Response
    {
        $disk = Storage::disk('public');
        $fullPath = $disk->path($path);
        $mimeType = $forcedMimeType ?: ($disk->mimeType($path) ?: 'application/octet-stream');

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
