<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Dto\EpisodeDTO;
use App\Entity\Episode;
use App\Message\ImportEpisodesMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ImportEpisodesHandler
{
    public function __construct(
        public EntityManagerInterface $em,
        public HttpClientInterface $client,
        public SerializerInterface $serializer,
        #[Autowire('%rickandmorty.api_episode_url%')]
        public string $episodeApiUrl
    ) {
    }

    public function __invoke(ImportEpisodesMessage $message): void
    {
        $url = $this->episodeApiUrl;

        do {
            $response = $this->client->request('GET', $url);
            $data = $response->toArray();

            foreach ($data['results'] as $characterData) {
                $characterDto = $this->serializer->denormalize($characterData, EpisodeDTO::class);
                $character = $this->em->getRepository(Episode::class)->findByTitle($characterDto->title);
                if (!$character) {
                    $character = new Episode();
                    $character->setTitle($characterDto->title);
                    $character->setReleaseDate($characterDto->release_date);
                    $character->setSeason($characterDto->season);
                    $character->setEpisodeNumber($characterDto->episode_number);
                    $this->em->persist($character);
                    $this->em->flush();
                }
            }

            $url = $data['info']['next'] ?? null;
        } while ($url);
    }
}
