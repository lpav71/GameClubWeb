<?php

namespace App\Services;

use App\Repositories\UserInfoRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class UserInfoService
{
    /**
     * @var UserInfoRepository
     */
    protected UserInfoRepository $repository;

    /**
     * UserInfoService constructor.
     *
     * @param UserInfoRepository $repository
     */
    public function __construct(UserInfoRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить смены пользователя
     *
     * @param int $userId
     * @param int $clubId
     * @param int $authUserId
     * @return Collection
     */
    public function getUserShifts(int $userId, int $clubId, int $authUserId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Finance::class, $clubId]);

        return $this->repository->getUserShifts($userId);
    }
}
