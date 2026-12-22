<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Table(keyType: 'string', incrementing: false)]
class Ticket extends Model
{
    use HasUuids;
}
