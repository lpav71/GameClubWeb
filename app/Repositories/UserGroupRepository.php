<?php

namespace App\Repositories;

use App\Models\UserGroup;
use Illuminate\Support\Collection;

class UserGroupRepository extends BaseRepository
{
    /**
     * @return UserGroup
     */
    protected function setModel(): UserGroup
    {
        return new UserGroup();
    }

    /**
     * Получить группы пользователей клуба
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
     * Создать группу пользователей
     *
     * @param array $data
     * @return UserGroup
     */
    public function createGroup(array $data): UserGroup
    {
        return $this->model->newQuery()->create($data);
    }

    /**
     * Обновить группу
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateGroup(int $id, array $data): bool
    {
        $group = $this->find($id);
        if (!$group) {
            return false;
        }
        $group->fill($data);
        return $group->save();
    }
}
