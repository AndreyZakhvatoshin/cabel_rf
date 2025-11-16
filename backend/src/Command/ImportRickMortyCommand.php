<?php

declare(strict_types=1);

namespace App\Command;

use App\Message\ImportCharactersMessage;
use App\Message\ImportEpisodesMessage;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(name: 'app:import-rickmorty')]
class ImportRickMortyCommand extends Command
{
    protected static $defaultName = 'app:import-rickmorty';

    private MessageBusInterface $bus;

    public function __construct(MessageBusInterface $bus)
    {
        parent::__construct();
        $this->bus = $bus;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->bus->dispatch(new ImportCharactersMessage());
        $this->bus->dispatch(new ImportEpisodesMessage());

        $output->writeln('Импорт поставлен в очередь.');

        return Command::SUCCESS;
    }
}
