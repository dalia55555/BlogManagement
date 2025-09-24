<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Storage;

class UploadService
{
    public function upload(string $path, UploadedFile $file)
    {

        if (config('filesystems.default') == 'local') {
            $path = Storage::disk('public')->putFile($path, $file);

            return '/storage/'.$path;
        } else {
            $path = Storage::put($path, $file, 'public');

            return Storage::url($path);
        }
    }
}
