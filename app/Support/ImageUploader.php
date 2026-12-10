<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Simpan gambar ke public/uploads/{folder} dan kembalikan path relatif
     * (dipakai langsung oleh asset()).
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("uploads/{$folder}"), $name);

        return "uploads/{$folder}/{$name}";
    }

    /**
     * Hapus file hasil upload. Gambar bawaan (images/...) tidak disentuh.
     */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
