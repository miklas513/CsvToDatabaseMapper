<?php

declare(strict_types=1);

namespace App\Validator;

final class CsvValidator
{
    private const array VALID_CSV_MIMES = [
        'text/csv',
        'text/plain',
        'application/csv',
        'application/vnd.ms-excel',
    ];

    public function isFileValidCsv(string $filePath): bool
    {
        $handle = fopen($filePath, 'rb');
        $isCsvReadable = $handle && false !== fgetcsv($handle, escape: '\\');

        $isFileEndingWithCsv = 'csv' === strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $isValidMimeType = in_array(mime_content_type($filePath), self::VALID_CSV_MIMES, true);

        return $isFileEndingWithCsv && $isValidMimeType && $isCsvReadable;
    }
}
