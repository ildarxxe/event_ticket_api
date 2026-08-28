<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Services\UserServiceInterface;
use App\Models\User;

class UserService implements UserServiceInterface {

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ){}

    public function createUser($userdata)
    {
        $userdata['role_id'] = $userdata['role'];
        $this->userRepository->createUser($userdata);
    }

    public function getUserData($user_id): User
    {
        return $this->userRepository->getUserById($user_id);
    }
}
