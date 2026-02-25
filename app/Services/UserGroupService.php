<?php

namespace App\Services;

use App\Models\UserGroup;
use App\Repositories\UserGroupRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class UserGroupService extends BaseService
{
    /**
     * @var UserGroupRepository
     */
    protected UserGroupRepository $repository;

    /**
     * UserGroupService constructor.
     *
     * @param UserGroupRepository $repository
     */
    public function __construct(UserGroupRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritDoc}
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * {@inheritDoc}
     */
    public function find(int $id): ?UserGroup
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): UserGroup
    {
        return $this->repository->create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Получить группы пользователей клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return array
     */
    public function getForClub(int $clubId, int $userId): array
    {
        // Gate::authorize('viewAny', [UserGroup::class, $clubId]);

        $groups = $this->repository->getForClub($clubId);
        $outData = [];

        foreach ($groups as $group) {
            $category = 'Нет';
            if ($group->category1 && $group->category2) {
                $category = 'Все';
            } elseif ($group->category1 && !$group->category2) {
                $category = 'Товары';
            } elseif (!$group->category1 && $group->category2) {
                $category = 'Услуги';
            }

            $outData[] = [
                'name' => $group->name,
                'discount' => $group->discount,
                'category' => $category,
                'amount' => $group->amount,
                'progress_return' => $group->progress_return == 0 ? 'Нет' : $group->progress_return,
                'id' => $group->id,
            ];
        }

        return $outData;
    }

    /**
     * Создать группу
     *
     * @param array $data
     * @param int $clubId
     * @return UserGroup
     */
    public function createGroup(array $data, int $clubId): UserGroup
    {
        // Gate::authorize('create', [UserGroup::class, $clubId]);

        $data['club_id'] = $clubId;

        return $this->repository->createGroup($data);
    }

    /**
     * Обновить группу
     *
     * @param int $id
     * @param array $data
     * @param int $clubId
     * @return bool
     */
    public function updateGroup(int $id, array $data, int $clubId): bool
    {
        $group = $this->repository->find($id);

        if (!$group || $group->club_id !== $clubId) {
            return false;
        }

        // Gate::authorize('update', $group);

        return $this->repository->updateGroup($id, $data);
    }
}
