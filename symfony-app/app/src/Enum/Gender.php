<?php

declare(strict_types=1);

namespace App\Enum;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';

    public function getLabel(): string
    {
        return match ($this) {
            self::MALE => 'male',
            self::FEMALE => 'female',
        };
    }

    /**
     * Zwraca wszystkie dostępne opcje dla formularza
     * @return array<string, string>
     */
    public static function getChoices(): array
    {
        return [
            self::MALE->getLabel() => self::MALE->value,
            self::FEMALE->getLabel() => self::FEMALE->value,
        ];
    }

    /**
     * Zwraca wszystkie wartości enuma
     * @return array<string>
     */
    public static function getValues(): array
    {
        return array_map(fn(self $case) => $case->value, self::cases());
    }
}
