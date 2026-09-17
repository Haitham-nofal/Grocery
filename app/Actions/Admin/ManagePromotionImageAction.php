<?php

namespace App\Actions\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManagePromotionImageAction
{
    /**
     * Get the configured filesystem disk for banner images (public or s3).
     */
    public function getDisk(): string
    {
        $default = config('filesystems.default', 'public');

        return $default === 'local' ? 'public' : $default;
    }

    /**
     * Upload an image file to the configured disk and return its storage path.
     */
    public function upload(UploadedFile $file, string $directory = 'promotions'): string
    {
        return $file->store($directory, $this->getDisk());
    }

    /**
     * Delete an existing image file from storage if it is a local/s3 stored path.
     */
    public function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', '//'])) {
            Storage::disk($this->getDisk())->delete($path);
        }
    }

    /**
     * Replace an old image file with a newly uploaded one, cleaning up the previous file.
     */
    public function replace(?string $oldPath, UploadedFile $newFile, string $directory = 'promotions'): string
    {
        $this->delete($oldPath);

        return $this->upload($newFile, $directory);
    }
}
