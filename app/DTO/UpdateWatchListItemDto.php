<?php

namespace App\DTO;

use App\Enums\WatchStatus;

class UpdateWatchListItemDto
{
    public function __construct(
        public array $data
    ) {}


    public static function fromArray(array $data): self
    {
        return new self($data);
    }


    public function toArray(): array
    {
        return $this->data;
    }
}
