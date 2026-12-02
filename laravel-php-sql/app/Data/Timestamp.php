<?php

namespace App\Data;

use DateTimeImmutable;
use DateTimeZone;

final class Timestamp
{
    // Same output as Eloquent's date serialization, so both apps return identical JSON.
    public const JSON_FORMAT = 'Y-m-d\TH:i:s.u\Z';

    private static ?DateTimeZone $utc = null;

    public static function fromDatabase(string $value): DateTimeImmutable
    {
        return new DateTimeImmutable($value, self::$utc ??= new DateTimeZone('UTC'));
    }
}
