<?php

namespace app\Contracts\Services;

use App\Models\User;

interface SessionServiceInterface {
    public function login($userdata): string;
    public function logout(User $user);
}
