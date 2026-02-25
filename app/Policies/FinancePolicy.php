<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Finance;

class FinancePolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра финансов
     *
     * @param User $user
     * @param Finance $finance
     * @return bool
     */
    public function view(User $user, Finance $finance): bool
    {
        return $this->belongsToClub($user, $finance->club_id);
    }

    /**
     * Проверка возможности просмотра списка финансов клуба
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
     * Проверка возможности открытия смены
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function openShift(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности закрытия смены
     *
     * @param User $user
     * @param Finance $finance
     * @return bool
     */
    public function closeShift(User $user, Finance $finance): bool
    {
        return $this->belongsToClub($user, $finance->club_id) && $this->isAdmin($user);
    }
}
