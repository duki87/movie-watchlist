<?php

namespace App\Services;

use App\DTO\AuthResponseDto;
use App\DTO\LoginUserDto;
use App\DTO\RegisterUserDto;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function registerUser(RegisterUserDto $dto): AuthResponseDto
    {
        $user = User::create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
        ]);

        $token = $this->generateAccessToken($user);

        return new AuthResponseDto($user, $token);
    }

    public function loginUser(LoginUserDto $dto): AuthResponseDto
    {
        if(!Auth::attempt($dto->toArray())){
            throw new Exception('Invalid email or password');
        }

        $user = User::firstWhere('email', $dto->email);
        $token = $this->generateAccessToken($user);
        return new AuthResponseDto($user, $token);
    }

    public function generateAccessToken(User $user): string
    {
        $token = $user->createToken('movie-watchlist-api')->plainTextToken;
        return explode('|', $token)[1];
    }
}
