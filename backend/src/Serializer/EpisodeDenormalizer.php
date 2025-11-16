<?php

declare(strict_types=1);

namespace App\Serializer;

use App\Dto\EpisodeDTO;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class EpisodeDenormalizer implements DenormalizerInterface
{
    public function supportsDenormalization($data, $type, $format = null, array $context = []): bool
    {
        return $type === EpisodeDTO::class;
    }

    public function denormalize($data, $class, $format = null, array $context = []): EpisodeDTO
    {
        // Приведение даты
        $airDate = new \DateTime($data['air_date']);

        // Парсинг episode "S01E02" на части
        if (preg_match('/S(\d+)E(\d+)/', $data['episode'], $matches)) {
            $season = (int)$matches[1];
            $episodeNumber = (int)$matches[2];
        } else {
            $season = 0;
            $episodeNumber = 0;
        }

        return new EpisodeDTO(
            $data['id'],
            $data['name'],
            $airDate,
            $season,
            $episodeNumber
        );
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            EpisodeDTO::class => true,
        ];
    }
}
