<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Promo;
use App\Models\Zone;

class PromoPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра промокода
     *
     * @param User $user
     * @param Promo $promo
     * @return bool
     */
    public function view(User $user, Promo $promo): bool
    {
        return $this->belongsToClub($user, $promo->club_id);
    }

    /**
     * Проверка возможности просмотра списка промокодов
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
     * Проверка возможности создания промокода
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function create(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }
}
