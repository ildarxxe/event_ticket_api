<?php

namespace App\Models;

use App\Support\RoleName;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $fillable = ['name'];

    protected function casts(): array
    {
        return [
            "name" => RoleName::class,
        ];
    }
}
