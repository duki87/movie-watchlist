<?php

namespace App\DTO;

use App\Models\User;

class AddWatchListItemDto
{
    public function __construct(
        public string $imdbId,
        public User $user,
    ) {}
}
