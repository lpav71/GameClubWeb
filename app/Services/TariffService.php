<?php

namespace App\Services;

use App\Models\Price;
use App\Repositories\TariffRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TariffService extends BaseService
{
    /**
     * @var TariffRepository
     */
    protected TariffRepository $repository;

    /**
     * TariffService constructor.
     *
     * @param TariffRepository $repository
     */
    public function __construct(TariffRepository $repository)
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
    public function find(int $id): ?Price
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Price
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
     * Получить тарифы клуба по типу
     *
     * @param int $clubId
     * @param int $tariffType
     * @param int $userId
     * @return Collection
     */
    public function getByType(int $clubId, int $tariffType, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Price::class, $clubId]);

        return $this->repository->getByType($clubId, $tariffType); // Возвращает Illuminate\Support\Collection
    }

    /**
     * Сохранить тарифы
     *
     * @param array $data
     * @param int $clubId
     * @return bool
     */
    public function saveTariffs(array $data, int $clubId): bool
    {
        // Gate::authorize('create', [Price::class, $clubId]);

        return $this->repository->saveTariffs($data);
    }

    /**
     * Получить зоны клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getZones(int $clubId, int $userId): Collection
    {
        return $this->repository->getZones($clubId);
    }
}
