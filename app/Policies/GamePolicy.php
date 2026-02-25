<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Game;
use App\Models\ClubSteamAccount;

class GamePolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра игры
     *
     * @param User $user
     * @param Game $game
     * @return bool
     */
    public function view(User $user, Game $game): bool
    {
        return $this->belongsToClub($user, $game->club_id);
    }

    /**
     * Проверка возможности просмотра списка игр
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
     * Проверка возможности создания игры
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
     * Проверка возможности редактирования игры
     *
     * @param User $user
     * @param Game $game
     * @return bool
     */
    public function update(User $user, Game $game): bool
    {
        return $this->belongsToClub($user, $game->club_id) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности управления Steam аккаунтом
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function manageSteamAccount(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }
}
