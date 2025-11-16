<?php

declare(strict_types=1);

namespace App\Dto;

class CharacterDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public string $status,
        public string $gender,
        public string $url,
    ) {
    }
}
