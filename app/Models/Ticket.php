<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TicketStatus;

class Ticket extends Model
{
    protected $fillable = [
        "event_id",
        "user_id",
        "status",
    ];

    protected $casts = [
        "status" => TicketStatus::class,
    ];
}
