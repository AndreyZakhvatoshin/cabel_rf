<?php

declare(strict_types=1);

namespace App\Dto;

class EpisodeDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public \DateTimeInterface $release_date,
        public int $season,
        public int $episode_number,
    ){}
}
