<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserGroup;

class UserGroupPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра группы
     *
     * @param User $user
     * @param UserGroup $userGroup
     * @return bool
     */
    public function view(User $user, UserGroup $userGroup): bool
    {
        return $this->belongsToClub($user, $userGroup->club_id);
    }

    /**
     * Проверка возможности просмотра списка групп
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
     * Проверка возможности создания группы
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
     * Проверка возможности редактирования группы
     *
     * @param User $user
     * @param UserGroup $userGroup
     * @return bool
     */
    public function update(User $user, UserGroup $userGroup): bool
    {
        return $this->belongsToClub($user, $userGroup->club_id) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности удаления группы
     *
     * @param User $user
     * @param UserGroup $userGroup
     * @return bool
     */
    public function delete(User $user, UserGroup $userGroup): bool
    {
        return $this->belongsToClub($user, $userGroup->club_id) && $this->isAdmin($user);
    }
}
