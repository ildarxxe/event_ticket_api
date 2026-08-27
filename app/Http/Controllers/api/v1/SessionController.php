<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignInRequest;
use App\Http\Requests\SignUpRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function SignUp(SignUpRequest $request): JsonResponse
    {
        $data = $request->validated();

        // UserService CreateUser

        return response()->json(["message" => "User successfully registered!"]);
    }

    public function SignIn(SignInRequest $request): JsonResponse
    {
        $data = $request->validated();

        // SessionService Login

        return response()->json(["message" => "User successfully logged in!"]);
    }

    public function SignOut(Request $request) {}
}
