<?php

class Validation
{
    private static function strlenUtf8(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }
        return strlen($value);
    }

    public static function required(string $value, string $label): string
    {
        $value = trim($value);
        if ($value === '') {
            throw new RuntimeException("El campo {$label} es obligatorio.");
        }
        return $value;
    }

    public static function maxLength(string $value, string $label, int $max): string
    {
        if ($max > 0 && self::strlenUtf8($value) > $max) {
            throw new RuntimeException("El campo {$label} no puede exceder {$max} caracteres.");
        }
        return $value;
    }

    public static function maxLengthRequired(string $value, string $label, int $max): string
    {
        $value = self::required($value, $label);
        return self::maxLength($value, $label, $max);
    }

    public static function lettersOnly(string $value, string $label, int $max): string
    {
        $value = self::required($value, $label);
        $value = self::maxLength($value, $label, $max);

        if (!preg_match('/^[\p{L} ]+$/u', $value)) {
            throw new RuntimeException("El campo {$label} solo debe contener letras.");
        }
        return $value;
    }

    public static function lettersOnlyNullable(?string $value, string $label, int $max): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);
        if ($value === '') {
            return null;
        }

        $value = self::maxLength($value, $label, $max);
        if (!preg_match('/^[\p{L} ]+$/u', $value)) {
            throw new RuntimeException("El campo {$label} solo debe contener letras.");
        }
        return $value;
    }
}

