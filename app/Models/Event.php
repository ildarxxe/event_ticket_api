<?php

namespace App\Models;

use App\Support\EventStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'capacity',
        'location',
        "status",
        'author_id',
    ];

    public function author(): BelongsTo {
        return $this->belongsTo(User::class, 'author_id');
    }

    protected $casts = [
        "status" => EventStatus::class,
    ];
}
