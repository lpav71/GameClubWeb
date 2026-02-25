<?php

namespace App\Services;

use App\Repositories\ReturnInfoRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class ReturnInfoService
{
    /**
     * @var ReturnInfoRepository
     */
    protected ReturnInfoRepository $repository;

    /**
     * ReturnInfoService constructor.
     *
     * @param ReturnInfoRepository $repository
     */
    public function __construct(ReturnInfoRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить информацию о возвратах
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getInfo(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\StoreOut::class, $clubId]);

        return $this->repository->getInfo($clubId);
    }

    /**
     * Фильтровать информацию о возвратах
     *
     * @param int $clubId
     * @param array $filters
     * @param int $userId
     * @return Collection
     */
    public function filter(int $clubId, array $filters, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\StoreOut::class, $clubId]);

        return $this->repository->filter($clubId, $filters);
    }
}
