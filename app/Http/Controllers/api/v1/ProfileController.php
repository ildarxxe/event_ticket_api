<?php

namespace App\Http\Controllers\api\v1;

use App\DTOs\UserProfileDTO;
use App\Http\Controllers\Controller;
use App\Services\UserService;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $userService
    ){}

    public function getProfile()
    {
        $profile = $this->userService->getUserData(auth()->id);
        $dto = UserProfileDTO::fromModel($profile);
        return response()->json($dto);
    }
}
