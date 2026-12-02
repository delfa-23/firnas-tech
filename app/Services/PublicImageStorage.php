<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PublicImageStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gambar tidak dapat disimpan ke penyimpanan publik.');
        }

        return $path;
    }

    public function delete(?string $path, string $directory): void
    {
        $prefix = trim($directory, '/').'/';

        if (
            $path === null
            || ! str_starts_with($path, $prefix)
            || str_contains($path, '..')
            || str_contains($path, '\\')
        ) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Gambar lama tidak dapat dihapus dari penyimpanan publik.');
        }
    }
}
