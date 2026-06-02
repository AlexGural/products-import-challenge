<?php

declare(strict_types=1);

namespace App\Presentation\Console;

use App\Application\Product\UseCase\ImportFeedUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:import',
    description: 'Json product import',
)]
final class ImportFeedCommand extends Command
{
    public function __construct(
        private readonly ImportFeedUseCase $importFeedUseCase,
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function configure(): void
    {
        $this->addArgument('file', InputArgument::REQUIRED, 'Path to file');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = $input->getArgument('file');

        if (!is_file($filePath) || !is_readable($filePath)) {
            $io->error("File is not readable: $filePath");

            return Command::FAILURE;
        }

        $result = $this->importFeedUseCase->execute($filePath);

        $io->success(sprintf(
            'Import complete. Processed: %d, skipped: %d, rows saved: %d',
            $result->processed,
            $result->skipped,
            $result->rowsSaved,
        ));

        return Command::SUCCESS;
    }
}
