<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Validator\CsvValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class CsvValidatorTest extends TestCase
{
    #[Test]
    #[TestDox('Checks if given file path is ValidCsv File')]
    #[DataProvider('getValidCsvFiles')]
    public function testIsValidFile(string $filePath): void
    {
        $validatorService = new CsvValidator();

        $this->assertTrue($validatorService->isFileValidCsv($filePath));
    }

    #[Test]
    #[TestDox('Checks assembled price label string depending on price and included data.')]
    #[DataProvider('getInvalidCsvFiles')]
    public function testIsInvalidFile(string $filePath): void
    {
        $validatorService = new CsvValidator();

        $this->assertFalse($validatorService->isFileValidCsv($filePath));
    }

    public static function getValidCsvFiles(): array
    {
        return [
            [__DIR__.'/TestFilesValid/feed.csv'],
        ];
    }

    public static function getInvalidCsvFiles(): array
    {
        return [
            [__DIR__.'/TestFilesInvalid/feed.doc'],
        ];
    }
}
