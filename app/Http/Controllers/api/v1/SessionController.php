<?php

namespace App\Http\Controllers\api\v1;

use app\Contracts\Services\SessionServiceInterface;
use App\Contracts\Services\UserServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\SignInRequest;
use App\Http\Requests\SignUpRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct(
        protected SessionServiceInterface $sessionService,
        protected UserServiceInterface $userService
    ){}

    public function SignUp(SignUpRequest $request): JsonResponse
    {
        $data = $request->validated();

        $this->userService->createUser($data);
        $token = $this->sessionService->login($data);

        return response()->json(["message" => "User successfully registered!", "token" => $token]);
    }

    public function SignIn(SignInRequest $request): JsonResponse
    {
        $data = $request->validated();

        $token = $this->sessionService->login($data);

        return response()->json(["message" => "User successfully logged in!", "token" => $token]);
    }

    public function SignOut(Request $request): JsonResponse
    {
        $this->sessionService->logout($request->user());

        return response()->json(["message" => "User successfully logged out!"]);
    }
}
