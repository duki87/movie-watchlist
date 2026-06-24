<?php

namespace App\DTO;

use App\Models\User;

class AuthResponseDto
{
    public function __construct(
        public User $user,
        public string $token
    ){}
}
