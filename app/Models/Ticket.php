<?php

namespace App\Models;

use App\Support\TicketStatus;
use Illuminate\Database\Eloquent\Model;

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
