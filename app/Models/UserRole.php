<?php

namespace App\Models;

use App\Support\RoleName;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $fillable = ['name'];
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            "name" => RoleName::class,
        ];
    }
}
