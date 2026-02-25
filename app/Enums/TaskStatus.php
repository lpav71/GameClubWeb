<?php

namespace App\Enums;

enum TaskStatus: int
{
    case NEW = 1;
    case IN_PROGRESS = 2;
    case REVIEW = 3;
    case COMPLETED = 4;
    case CANCELLED = 5;

    public function label(): string
    {
        return match($this) {
            self::NEW => 'Новая',
            self::IN_PROGRESS => 'В работе',
            self::REVIEW => 'На проверке',
            self::COMPLETED => 'Завершена',
            self::CANCELLED => 'Отменена',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::NEW => 'blue',
            self::IN_PROGRESS => 'yellow',
            self::REVIEW => 'orange',
            self::COMPLETED => 'green',
            self::CANCELLED => 'red',
        };
    }

    public static function activeStatuses(): array
    {
        return [
            self::NEW->value,
            self::IN_PROGRESS->value,
            self::REVIEW->value,
        ];
    }
}
