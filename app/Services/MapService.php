<?php

namespace App\Services;

use App\Models\Map;
use App\Repositories\MapRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class MapService extends BaseService
{
    /**
     * @var MapRepository
     */
    protected MapRepository $repository;

    /**
     * MapService constructor.
     *
     * @param MapRepository $repository
     */
    public function __construct(MapRepository $repository)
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
    public function find(int $id): ?Map
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Map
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
     * Получить карту клуба с зонами
     *
     * @param int $clubId
     * @param int $userId
     * @return array
     */
    public function getMapWithZones(int $clubId, int $userId): array
    {
        // Gate::authorize('viewAny', [Map::class, $clubId]);

        return $this->repository->getMapWithZones($clubId);
    }

    /**
     * Сохранить позицию компьютера
     *
     * @param int $comp
     * @param int $clubId
     * @param float $posX
     * @param float $posY
     * @return bool
     */
    public function savePosition(int $comp, int $clubId, float $posX, float $posY): bool
    {
        $map = $this->repository->savePosition($comp, $clubId, $posX, $posY);
        return $map !== null;
    }

    /**
     * Сохранить новую позицию
     *
     * @param array $data
     * @return Map
     */
    public function saveNewPosition(array $data): Map
    {
        // Gate::authorize('create', [Map::class, $data['club_id']]);

        return $this->repository->saveNewPosition($data);
    }

    /**
     * Найти компьютеры для добавления
     *
     * @param int $clubId
     * @param int $zoneId
     * @return array
     */
    public function findPCForAdd(int $clubId, int $zoneId): array
    {
        // Gate::authorize('create', [Map::class, $clubId]);

        return $this->repository->findPCForAdd($clubId, $zoneId);
    }

    /**
     * Получить карту с ID пользователей
     *
     * @param int $clubId
     * @return Collection
     */
    public function getMapWithUserId(int $clubId): Collection
    {
        return $this->repository->getMapWithUserId($clubId);
    }

    /**
     * Отключить SOS
     *
     * @param int $id
     * @param int $clubId
     * @return int|null
     */
    public function stopSOS(int $id, int $clubId): ?int
    {
        $map = $this->repository->find($id);

        if (!$map || $map->club_id !== $clubId) {
            return null;
        }

        return $this->repository->stopSOS($id);
    }
}
