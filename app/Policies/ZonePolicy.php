<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Zone;

class ZonePolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра зоны
     *
     * @param User $user
     * @param Zone $zone
     * @return bool
     */
    public function view(User $user, Zone $zone): bool
    {
        return $this->belongsToClub($user, $zone->club_id);
    }

    /**
     * Проверка возможности просмотра списка зон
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
     * Проверка возможности создания зоны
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
