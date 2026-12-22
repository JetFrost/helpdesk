<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Table(keyType: 'string', incrementing: false)]
class Comment extends Model
{
    use HasUuids;

    protected $attributes = [
        'options' => [],
        'is_internal' => true
    ];
}
