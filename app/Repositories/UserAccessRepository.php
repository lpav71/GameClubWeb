<?php

namespace App\Repositories;

use App\Models\UserAccess;
use Illuminate\Database\Eloquent\Model;

class UserAccessRepository extends BaseRepository
{
    /**
     * @return UserAccess
     */
    protected function setModel(): UserAccess
    {
        return new UserAccess();
    }

    /**
     * Получить права доступа пользователя
     *
     * @param int $userId
     * @param int $clubId
     * @return Model|null
     */
    public function getForUser(int $userId, int $clubId): ?Model
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('club_id', $clubId)
            ->first();
    }

    /**
     * Создать или получить права доступа
     *
     * @param int $userId
     * @param int $clubId
     * @return Model
     */
    public function getOrCreate(int $userId, int $clubId): Model
    {
        $access = $this->getForUser($userId, $clubId);

        if (!$access) {
            return $this->model->newQuery()->create([
                'user_id' => $userId,
                'club_id' => $clubId,
            ]);
        }

        return $access;
    }

    /**
     * Обновить права доступа
     *
     * @param int $userId
     * @param int $clubId
     * @param array $data
     * @return bool
     */
    public function updateAccess(int $userId, int $clubId, array $data): bool
    {
        $access = $this->getForUser($userId, $clubId);

        if (!$access) {
            return false;
        }

        return $access->update($data);
    }
}
