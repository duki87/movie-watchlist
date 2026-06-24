<?php

namespace App\DTO;

class RegisterUserDto
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password
    ) {}
}
