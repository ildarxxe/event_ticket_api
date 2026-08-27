<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface {
    public function createUser($userdata) {
        User::query()->create($userdata);
    }

    public function getUserByName(string $name): ?User {
        return User::query()->where('name', $name)->first();
    }

    public function getUserByID(int $id): ?User
    {
        return User::query()->where('id', $id)->firstOrFail();
    }
}
