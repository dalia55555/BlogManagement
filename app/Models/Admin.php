<?php

namespace App\Models;

use App\Traits\SetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable,SetPassword;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'is_active',
    ];
}
