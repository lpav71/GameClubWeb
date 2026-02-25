<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Store;

class ShopPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра товара
     *
     * @param User $user
     * @param Store $store
     * @return bool
     */
    public function view(User $user, Store $store): bool
    {
        return $this->belongsToClub($user, $store->club_id);
    }

    /**
     * Проверка возможности просмотра списка товаров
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
     * Проверка возможности создания товара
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
     * Проверка возможности редактирования товара
     *
     * @param User $user
     * @param Store $store
     * @return bool
     */
    public function update(User $user, Store $store): bool
    {
        return $this->belongsToClub($user, $store->club_id) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности удаления товара
     *
     * @param User $user
     * @param Store $store
     * @return bool
     */
    public function delete(User $user, Store $store): bool
    {
        return $this->belongsToClub($user, $store->club_id) && $this->isAdmin($user);
    }
}
