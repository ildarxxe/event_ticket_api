<?php

namespace App\DTOs;

use App\Models\User;

final readonly class UserProfileDTO {
    public static function fromModel(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            role: $user->role->name,
        );
    }
}
