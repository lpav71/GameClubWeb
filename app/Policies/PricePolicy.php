<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Price;

class PricePolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра тарифа
     *
     * @param User $user
     * @param Price $price
     * @return bool
     */
    public function view(User $user, Price $price): bool
    {
        return $this->belongsToClub($user, $price->club_id);
    }

    /**
     * Проверка возможности просмотра списка тарифов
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
     * Проверка возможности создания тарифа
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function create(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности редактирования тарифа
     *
     * @param User $user
     * @param Price $price
     * @return bool
     */
    public function update(User $user, Price $price): bool
    {
        return $this->belongsToClub($user, $price->club_id) && $this->isAdmin($user);
    }
}
