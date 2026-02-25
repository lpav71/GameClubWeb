<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Position;
use App\Models\UserSetting;

class PositionPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра позиции
     *
     * @param User $user
     * @param Position $position
     * @return bool
     */
    public function view(User $user, Position $position): bool
    {
        return $this->belongsToClub($user, $position->club_id);
    }

    /**
     * Проверка возможности просмотра списка позиций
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
     * Проверка возможности создания позиции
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
     * Проверка возможности отправки приглашения
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function sendInvitation(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности управления UserSetting
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function manageUserSetting(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }
}
