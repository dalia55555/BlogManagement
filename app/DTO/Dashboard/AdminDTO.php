<?php

namespace App\DTO\Dashboard;

use Spatie\LaravelData\Data;

class AdminDTO extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public ?string $password = null,
    ) {}
}
