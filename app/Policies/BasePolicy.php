<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class BasePolicy
{
    use HandlesAuthorization;

    /**
     * Проверка принадлежности к клубу
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    protected function belongsToClub(User $user, int $clubId): bool
    {
        return $user->club_id === $clubId;
    }

    /**
     * Проверка на администратора
     *
     * @param User $user
     * @return bool
     */
    protected function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Проверка на супер-администратора
     *
     * @param User $user
     * @return bool
     */
    protected function isSuperAdmin(User $user): bool
    {
        return $user->role === 'super_admin';
    }
}
