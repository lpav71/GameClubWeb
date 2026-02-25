<?php

namespace App\Services;

use App\Models\Zone;
use App\Repositories\ZoneRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class ZoneService extends BaseService
{
    /**
     * @var ZoneRepository
     */
    protected ZoneRepository $repository;

    /**
     * ZoneService constructor.
     *
     * @param ZoneRepository $repository
     */
    public function __construct(ZoneRepository $repository)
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
    public function find(int $id): ?Zone
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Zone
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
     * Получить все зоны клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getForClub(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Zone::class, $clubId]);

        return $this->repository->getForClub($clubId);
    }

    /**
     * Добавить новую зону
     *
     * @param string $zoneName
     * @param int $clubId
     * @return Zone
     */
    public function addZone(string $zoneName, int $clubId): Zone
    {
        // Gate::authorize('create', [Zone::class, $clubId]);

        $maxNum = $this->repository->getMaxNum($clubId);

        return $this->repository->create([
            'club_id' => $clubId,
            'name' => $zoneName,
            'num' => $maxNum + 1,
        ]);
    }
}
