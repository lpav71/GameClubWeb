<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Client;

class ClientPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра клиента
     *
     * @param User $user
     * @param Client $client
     * @return bool
     */
    public function view(User $user, Client $client): bool
    {
        return $this->belongsToClub($user, $client->club_id);
    }

    /**
     * Проверка возможности просмотра списка клиентов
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
     * Проверка возможности создания клиента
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
     * Проверка возможности редактирования клиента
     *
     * @param User $user
     * @param Client $client
     * @return bool
     */
    public function update(User $user, Client $client): bool
    {
        return $this->belongsToClub($user, $client->club_id) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности создания заметки
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function createNote(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId);
    }
}
