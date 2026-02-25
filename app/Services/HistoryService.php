<?php

namespace App\Services;

use App\Repositories\HistoryRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class HistoryService
{
    /**
     * @var HistoryRepository
     */
    protected HistoryRepository $repository;

    /**
     * HistoryService constructor.
     *
     * @param HistoryRepository $repository
     */
    public function __construct(HistoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить историю депозитов
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getDeposits(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Cashbox::class, $clubId]);

        return $this->repository->getDeposits($clubId);
    }

    /**
     * Получить историю продаж
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getSales(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Cashbox::class, $clubId]);

        return $this->repository->getSales($clubId);
    }

    /**
     * Получить детали продажи
     *
     * @param int $cashboxId
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getSaleDetails(int $cashboxId, int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Cashbox::class, $clubId]);

        return $this->repository->getSaleDetails($cashboxId);
    }
}
