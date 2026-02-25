<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\ClientRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class ClientService extends BaseService
{
    /**
     * @var ClientRepository
     */
    protected ClientRepository $repository;

    /**
     * ClientService constructor.
     *
     * @param ClientRepository $repository
     */
    public function __construct(ClientRepository $repository)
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
    public function find(int $id): ?Client
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Client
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
     * Получить всех клиентов клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getForClub(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Client::class, $clubId]);

        return $this->repository->getForClub($clubId);
    }

    /**
     * Получить логин клиента по ID
     *
     * @param int $clientId
     * @return string|null
     */
    public function getLoginById(int $clientId): ?string
    {
        return $this->repository->getLoginById($clientId);
    }
}
