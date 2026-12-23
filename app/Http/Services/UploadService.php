<?php

namespace App\Http\Services;

use Illuminate\Http\UploadedFile;

class UploadService
{
    /**
     * Store an image on the public disk and return its URL path.
     *
     * The file name is generated: a client-supplied name could overwrite
     * another upload or carry an executable extension.
     */
    public function store(UploadedFile $file): string|false
    {
        $path = $file->store('uploads/'.date('Y/m/d'), 'public');

        return $path === false ? false : '/storage/'.$path;
    }
}
