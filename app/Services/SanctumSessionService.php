<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use app\Contracts\Services\SessionServiceInterface;
use App\Models\User;
use App\Support\AppErrors;
use Illuminate\Support\Facades\Hash;

class SanctumSessionService implements SessionServiceInterface {

    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ){}

    public function login($userdata): string
    {
        $user = $this->userRepository->getUserByName($userdata['name']);
        if (!$user || !Hash::check($userdata['password'], $user['password'])) {
            throw AppErrors::invalidCredentials();
        }
        return $user->createToken('auth_token')->plainTextToken;
    }

    public function logout(User $user)
    {
        $token = $user->currentAccessToken();
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }
    }
}
