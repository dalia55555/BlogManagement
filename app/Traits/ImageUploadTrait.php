<?php

namespace App\Traits;

use App;
use App\Services\UploadService;

trait ImageUploadTrait
{
    protected $uploadPath = 'uploads';

    public function getImageAttribute($value)
    {
        if ($value) {
            return asset($value);
        } elseif (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        } else {
            return asset('placeholder.png');
        }
    }

    public function setImageAttribute($value)
    {
        if (is_file($value)) {
            $uploadService = App::make(UploadService::class);
            $this->attributes['image'] = $uploadService->upload($this->uploadPath, $value);
        } else {
            $this->attributes['image'] = $value;
        }

    }
}
