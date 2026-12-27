<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function storeBase64OrKeep(?string $value, string $directory): ?string
    {
        if (! $value) {
            return null;
        }

        if (! str_starts_with($value, 'data:image/')) {
            return $value;
        }

        if (! preg_match('/^data:image\/([a-zA-Z0-9+.-]+);base64,(.+)$/', $value, $matches)) {
            return null;
        }

        $extension = strtolower($matches[1]);
        if ($extension === 'jpeg') {
            $extension = 'jpg';
        } elseif ($extension === 'svg+xml') {
            $extension = 'svg';
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false) {
            return null;
        }

        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $binary);

        return '/storage/'.$path;
    }
}
