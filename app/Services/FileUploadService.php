<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /** Store an uploaded file and return its relative path (e.g. uploads/packages/xyz.jpg). */
    public function upload(?UploadedFile $file, string $folder = 'uploads', ?string $oldPath = null): ?string
    {
        if (! $file instanceof UploadedFile) {
            return $oldPath;
        }

        $name = Str::random(20).'-'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs("uploads/{$folder}", $name, 'public');

        $this->delete($oldPath);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'assets/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Upload many files, returns array of paths. */
    public function uploadMany(?array $files, string $folder = 'uploads'): array
    {
        $paths = [];
        foreach ((array) $files as $file) {
            if ($p = $this->upload($file, $folder)) {
                $paths[] = $p;
            }
        }

        return $paths;
    }
}
