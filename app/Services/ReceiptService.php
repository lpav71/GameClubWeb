<?php

namespace App\Services;

use App\Repositories\ReceiptRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class ReceiptService
{
    /**
     * @var ReceiptRepository
     */
    protected ReceiptRepository $repository;

    /**
     * ReceiptService constructor.
     *
     * @param ReceiptRepository $repository
     */
    public function __construct(ReceiptRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить все накладные
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getAllForClub(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\StoreCreate::class, $clubId]);

        return $this->repository->getAllForClub($clubId);
    }

    /**
     * Фильтровать накладные
     *
     * @param int $clubId
     * @param array $filters
     * @param int $userId
     * @return Collection
     */
    public function filter(int $clubId, array $filters, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\StoreCreate::class, $clubId]);

        return $this->repository->filter($clubId, $filters);
    }
}
