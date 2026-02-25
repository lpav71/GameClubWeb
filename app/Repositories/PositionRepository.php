<?php

namespace App\Repositories;

use App\Models\Position;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Collection;

class PositionRepository extends BaseRepository
{
    /**
     * @return Position
     */
    protected function setModel(): Position
    {
        return new Position();
    }

    /**
     * Получить все позиции клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getForClub(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->get();
    }

    /**
     * Получить пользователей с позициями
     *
     * @param int $clubId
     * @return Collection
     */
    public function getUsersWithPositions(int $clubId): Collection
    {
        return User::where('users.club_id', $clubId)
            ->leftJoin('position', 'position.id', '=', 'users.position_id')
            ->get(['users.id', 'users.name', 'users.icon']);
    }

    /**
     * Сохранить приглашение
     *
     * @param array $data
     * @return UserSetting
     */
    public function saveInvitation(array $data): UserSetting
    {
        return UserSetting::create($data);
    }
}
