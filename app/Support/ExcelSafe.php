<?php

namespace App\Support;

final class ExcelSafe
{
    public static function text(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        if (preg_match('/^[=+\-@\t\r\n]/u', $value) === 1) {
            return '\''.$value;
        }

        return $value;
    }
}
