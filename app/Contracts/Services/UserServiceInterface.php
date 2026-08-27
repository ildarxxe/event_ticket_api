<?php

namespace App\Contracts\Services;

use App\Models\User;

interface UserServiceInterface
{
    public function createUser($userdata);
    public function getUserData($user_id): User;
}
