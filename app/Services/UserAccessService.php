<?php

namespace App\Services;

use App\Models\UserAccess;
use App\Repositories\UserAccessRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class UserAccessService
{
    /**
     * @var UserAccessRepository
     */
    protected UserAccessRepository $repository;

    /**
     * UserAccessService constructor.
     *
     * @param UserAccessRepository $repository
     */
    public function __construct(UserAccessRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить права доступа
     *
     * @param int $userId
     * @param int $clubId
     * @param int $authUserId
     * @return Model|null
     */
    public function getAccesses(int $userId, int $clubId, int $authUserId): ?Model
    {
        // Gate::authorize('viewAny', [UserAccess::class, $clubId]);

        return $this->repository->getOrCreate($userId, $clubId);
    }

    /**
     * Обновить права доступа
     *
     * @param int $userId
     * @param int $clubId
     * @param array $data
     * @param int $authUserId
     * @return bool
     */
    public function updateAccess(int $userId, int $clubId, array $data, int $authUserId): bool
    {
        // Gate::authorize('update', [UserAccess::class, $clubId]);

        return $this->repository->updateAccess($userId, $clubId, $data);
    }
}
