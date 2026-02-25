<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Booking;

class BookingPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра бронирования
     *
     * @param User $user
     * @param Booking $booking
     * @return bool
     */
    public function view(User $user, Booking $booking): bool
    {
        return $this->belongsToClub($user, $booking->club_id);
    }

    /**
     * Проверка возможности просмотра списка бронирований
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function viewAny(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId);
    }

    /**
     * Проверка возможности создания бронирования
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function create(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId);
    }

    /**
     * Проверка возможности отмены бронирования
     *
     * @param User $user
     * @param Booking $booking
     * @return bool
     */
    public function cancel(User $user, Booking $booking): bool
    {
        return $this->belongsToClub($user, $booking->club_id);
    }
}
