<?php

namespace App\Traits;

use App;
use App\Services\UploadService;

trait HasImages
{
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->images)) {
            if (is_file($value)) {
                $uploadService = App::make(UploadService::class);
                $value = $uploadService->upload($this->uploadPath, $value);
            }
        }

        return parent::setAttribute($key, $value);
    }

    public function getAttribute($key)
    {
        if (in_array($key, $this->images)) {
            if (! filter_var($this->attributes[$key], FILTER_VALIDATE_URL)) {
                $this->attributes[$key] = asset($this->attributes[$key]);
            }
        }

        return parent::getAttribute($key);
    }
}
