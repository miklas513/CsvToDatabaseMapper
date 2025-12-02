<?php

declare(strict_types=1);

namespace App\Tests\Command;

use App\Command\CsvToDataBaseConverterCommand;
use App\Entity\Feed;
use App\Repository\FeedRepositoryInterface;
use App\Validator\CsvValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

class CsvToDataBaseConverterCommandTest extends TestCase
{
    private FeedRepositoryInterface&MockObject $repository;
    private CsvValidator $csvValidator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(FeedRepositoryInterface::class);
        $this->csvValidator = new CsvValidator();
    }

    #[Test]
    #[TestDox('Executes command successfully with valid CSV files')]
    #[DataProvider('getValidCsvFiles')]
    public function testExecutesSuccessfully(string $filePath, bool $feedExists, int $expectedSaveCount): void
    {
        $existingFeed = $feedExists ? $this->createMock(Feed::class) : null;
        $this->repository->method('findOneByGtin')->willReturn($existingFeed);

        if ($expectedSaveCount > 0) {
            $this->repository->expects($this->exactly($expectedSaveCount))->method('save');
        } else {
            $this->repository->expects($this->never())->method('save');
        }

        $commandTester = $this->executeCommand($filePath);

        $this->assertSame(0, $commandTester->getStatusCode());
        $this->assertStringContainsString('CSV File is valid', $commandTester->getDisplay());
        $this->assertStringContainsString('CSV data imported successfully', $commandTester->getDisplay());
    }

    #[Test]
    #[TestDox('Executes command with failure for invalid inputs')]
    #[DataProvider('getFailureCases')]
    public function testExecutesWithFailure(string $filePath, int $expectedStatusCode, string $expectedMessage): void
    {
        $commandTester = $this->executeCommand($filePath);

        $this->assertSame($expectedStatusCode, $commandTester->getStatusCode());
        $this->assertStringContainsString($expectedMessage, $commandTester->getDisplay());
    }

    #[Test]
    #[TestDox('Handles invalid data rows gracefully')]
    #[DataProvider('getInvalidDataFiles')]
    public function testHandlesInvalidDataGracefully(string $filePath, string $expectedMessage): void
    {
        $this->repository->method('findOneByGtin')->willReturn(null);

        $commandTester = $this->executeCommand($filePath);

        $this->assertSame(0, $commandTester->getStatusCode());
        $this->assertStringContainsString($expectedMessage, $commandTester->getDisplay());
    }

    private function executeCommand(string $filePath): CommandTester
    {
        $command = new CsvToDataBaseConverterCommand($this->repository, $this->csvValidator);
        $commandTester = new CommandTester($command);
        $commandTester->execute(['filePath' => $filePath]);

        return $commandTester;
    }

    public static function getValidCsvFiles(): array
    {
        return [
            'single row - existing feed skipped' => [
                __DIR__.'/TestFilesValid/single_row.csv',
                true, // feed exists
                0, // expected save count (skipped)
            ],
        ];
    }

    public static function getFailureCases(): array
    {
        return [
            'empty file path' => [
                '',
                1,
                'File path can not be empty',
            ],
            'non-existent file' => [
                '/non/existent/file.csv',
                1,
                'File path does not exist',
            ],
            'invalid file format' => [
                __DIR__.'/../Service/TestFilesInvalid/feed.doc',
                1,
                'File is not a valid CSV file',
            ],
        ];
    }

    public static function getInvalidDataFiles(): array
    {
        return [
            'invalid language code' => [
                __DIR__.'/TestFilesInvalid/invalid_language.csv',
                'Could not save feed',
            ],
            'invalid price (negative)' => [
                __DIR__.'/TestFilesInvalid/invalid_price.csv',
                'Could not save feed',
            ],
            'invalid gtin (non-numeric)' => [
                __DIR__.'/TestFilesInvalid/invalid_gtin.csv',
                'Could not save feed',
            ],
            'invalid stock (negative)' => [
                __DIR__.'/TestFilesInvalid/invalid_stock.csv',
                'Could not save feed',
            ],
            'invalid price (zero)' => [
                __DIR__.'/TestFilesInvalid/invalid_zero_price.csv',
                'Could not save feed',
            ],
            'invalid stock (zero)' => [
                __DIR__.'/TestFilesInvalid/invalid_zero_stock.csv',
                'Could not save feed',
            ],
        ];
    }
}
