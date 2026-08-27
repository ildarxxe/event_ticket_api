<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface UserRepositoryInterface {
    public function createUser($userdata);
    public function getUserByName(string $name): ?User;
    public function getUserByID(int $id): ?User;
}
