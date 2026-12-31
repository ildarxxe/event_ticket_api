<?php

namespace App\DTOs;

use App\Models\User;
use App\Support\RoleName;

final readonly class UserProfileDTO {
    public function __construct(
        public int $id,
        public string $name,
        public RoleName $role,
    ){}

    public static function fromModel(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            role: $user->role->name,
        );
    }
}
