<?php

namespace App\Enums;

enum NotificationType: int
{
    case BOOKING = 3;
    case DEPOSIT = 4;
    case BONUS = 6;
    case REFUND = 7;
    case PURCHASE = 8;
    case CANCEL = 9;
    case WARNING = 10;
    case INFO = 17;

    public function label(): string
    {
        return match($this) {
            self::BOOKING => 'Бронирование',
            self::DEPOSIT => 'Депозит',
            self::BONUS => 'Бонус',
            self::REFUND => 'Возврат',
            self::PURCHASE => 'Покупка',
            self::CANCEL => 'Отмена',
            self::WARNING => 'Предупреждение',
            self::INFO => 'Информация',
        };
    }
}
