<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Feed;
use App\Repository\FeedRepositoryInterface;
use App\Validator\CsvValidator;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Webmozart\Assert\InvalidArgumentException;

#[AsCommand(
    name: 'CsvToDataBaseConverter',
    description: 'Add a short description for your command',
)]
class CsvToDataBaseConverterCommand extends Command
{
    private const ARGUMENT_FILEPATH = 'filePath';

    public function __construct(
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly CsvValidator $fileCheckerService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument(self::ARGUMENT_FILEPATH, InputArgument::REQUIRED, 'File path to the csv which should ');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = (string) $input->getArgument(self::ARGUMENT_FILEPATH);

        if ('' === $filePath) {
            $io->note('File path can not be empty');

            return Command::FAILURE;
        }

        if (!file_exists($filePath)) {
            $io->note('File path does not exist');

            return Command::FAILURE;
        }

        if (!$this->fileCheckerService->isFileValidCsv($filePath)) {
            $io->note('File is not a valid CSV file');

            return Command::FAILURE;
        }

        $io->info('CSV File is valid');

        $csvFile = fopen($filePath, 'rb');
        if (false === $csvFile) {
            $io->error('Could not open CSV file');

            return Command::FAILURE;
        }

        // skip first row
        fgetcsv($csvFile);

        $rows = [];
        while (($row = fgetcsv($csvFile)) !== false) {
            $rows[] = $row;
        }

        $io->info('Start inserting Feeds to database');
        foreach ($rows as $row) {
            [$gtin] = $row;
            if ($this->feedAlreadyExists((string) $gtin)) {
                continue;
            }

            try {
                $feed = Feed::createFromArray($row);
                $this->feedRepository->save($feed);
            } catch (InvalidArgumentException|\ValueError $exception) {
                $io->info(sprintf('Could not save feed with gtin %s because %s', $gtin, $exception->getMessage()));
            }
        }

        $io->success('CSV data imported successfully');

        return Command::SUCCESS;
    }

    private function feedAlreadyExists(string $gtin): bool
    {
        $feed = $this->feedRepository->findOneByGtin($gtin);

        return null !== $feed;
    }
}
