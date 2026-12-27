<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUpload
{
    protected function storeImage(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, config('filesystems.default'));
    }

    protected function deleteImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk(config('filesystems.default'));

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
