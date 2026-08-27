<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Services\UserServiceInterface;

class UserService implements UserServiceInterface {

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ){}

    public function createUser($userdata)
    {
        $this->userRepository->createUser($userdata);
    }
}
