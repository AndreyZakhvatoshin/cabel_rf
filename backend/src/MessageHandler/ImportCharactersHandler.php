<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Dto\CharacterDTO;
use App\Entity\Character;
use App\Message\ImportCharactersMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ImportCharactersHandler
{
    public function __construct(
        public EntityManagerInterface $em,
        public HttpClientInterface $client,
        public SerializerInterface $serializer,
        #[Autowire('%rickandmorty.api_character_url%')]
        public string $characterApiUrl
    ) {
    }

    public function __invoke(ImportCharactersMessage $message): void
    {
        $url = $this->characterApiUrl;

        do {
            $response = $this->client->request('GET', $url);
            $data = $response->toArray();

            foreach ($data['results'] as $characterData) {
                $characterDto = $this->serializer->denormalize($characterData, CharacterDTO::class);
                $character = $this->em->getRepository(Character::class)->findByName($characterDto->name);
                if (!$character) {
                    $character = new Character();
                    $character->setName($characterDto->name);
                    $character->setGender($characterDto->gender);
                    $character->setStatus($characterDto->status);
                    $character->setUrl($characterDto->url);
                    $this->em->persist($character);
                    $this->em->flush();
                }
            }

            $url = $data['info']['next'] ?? null;
        } while ($url);
    }
}
