<?php

namespace App\Enum;

enum Language: string
{
    case ITALIAN = 'it';
    case SPANISH = 'es';
    case ENGLISH = 'en';
    case FRENCH = 'fr';
    case GERMAN = 'de';

    /**
     * @throws \ValueError
     */
    public static function fromString(string $value): self
    {
        return self::from($value);
    }
}
