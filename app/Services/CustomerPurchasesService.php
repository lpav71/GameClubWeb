<?php

namespace App\Services;

use App\Repositories\CustomerPurchasesRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class CustomerPurchasesService
{
    /**
     * @var CustomerPurchasesRepository
     */
    protected CustomerPurchasesRepository $repository;

    /**
     * CustomerPurchasesService constructor.
     *
     * @param CustomerPurchasesRepository $repository
     */
    public function __construct(CustomerPurchasesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить все покупки
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getAll(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\AppPay::class, $clubId]);

        return $this->repository->getAll($clubId);
    }

    /**
     * Фильтровать покупки
     *
     * @param int $clubId
     * @param array $filters
     * @param int $userId
     * @return Collection
     */
    public function filter(int $clubId, array $filters, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\AppPay::class, $clubId]);

        return $this->repository->filter($clubId, $filters);
    }

    /**
     * Получить детали покупки
     *
     * @param int $appPayId
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getDetails(int $appPayId, int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\AppPay::class, $clubId]);

        return $this->repository->getDetails($appPayId);
    }

    /**
     * Обновить доставку
     *
     * @param int $id
     * @param int $clubId
     * @param int $userId
     * @return bool
     */
    public function updateDelivery(int $id, int $clubId, int $userId): bool
    {
        // Gate::authorize('update', [\App\Models\AppPay::class, $clubId]);

        return $this->repository->updateDelivery($id);
    }
}
