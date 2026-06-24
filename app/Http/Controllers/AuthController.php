<?php

namespace App\Http\Controllers;

use App\DTO\LoginUserDto;
use App\DTO\RegisterUserDto;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    )
    { }

    public function register(RegisterUserRequest $request)
    {
        $response = $this->authService->registerUser(
            new RegisterUserDto($request->name, $request->email, $request->password)
        );

        return response()->json([
            'user' => new UserResource($response->user),
            'token' => $response->token
        ],201);
    }

    public function login(LoginUserRequest $request)
    {
        $response = $this->authService->loginUser(
            new LoginUserDto($request->email, $request->password)
        );

        return response()->json([
            'user' => new UserResource($response->user),
            'token' => $response->token
        ],200);
    }
}
