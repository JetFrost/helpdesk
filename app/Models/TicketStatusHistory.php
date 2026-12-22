<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Table('ticket_status_history', keyType: 'string', incrementing: false)]
class TicketStatusHistory extends Model
{
    use HasUuids;

}
