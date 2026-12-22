<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    
    protected $attributes = [
        'options' => [],
        'is_active' => true
    ];
}
