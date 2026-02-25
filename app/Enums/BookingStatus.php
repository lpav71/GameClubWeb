<?php

namespace App\Enums;

enum BookingStatus: int
{
    case PENDING = 0;
    case CONFIRMED = 1;
    case ACTIVE = 2;
    case COMPLETED = 3;
    case CANCELLED = 4;

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Ожидает',
            self::CONFIRMED => 'Подтверждена',
            self::ACTIVE => 'Активна',
            self::COMPLETED => 'Завершена',
            self::CANCELLED => 'Отменена',
        };
    }
}
