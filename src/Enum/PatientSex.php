<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Значения повторяют целочисленный формат поля PATIENTS.POL исходной БД.
 */
enum PatientSex: int
{
    case Unknown = 0;
    case Female = 1;
    case Male = 2;

    public function label(): string
    {
        return match ($this) {
            self::Unknown => 'Не указан',
            self::Female => 'Женский',
            self::Male => 'Мужской',
        };
    }
}
