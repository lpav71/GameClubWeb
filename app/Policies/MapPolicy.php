<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Map;

class MapPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра карты
     *
     * @param User $user
     * @param Map $map
     * @return bool
     */
    public function view(User $user, Map $map): bool
    {
        return $this->belongsToClub($user, $map->club_id);
    }

    /**
     * Проверка возможности просмотра списка карт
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
     * Проверка возможности создания записи на карте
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
     * Проверка возможности редактирования записи на карте
     *
     * @param User $user
     * @param Map $map
     * @return bool
     */
    public function update(User $user, Map $map): bool
    {
        return $this->belongsToClub($user, $map->club_id) && $this->isAdmin($user);
    }
}
