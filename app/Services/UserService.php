<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientsNotes;
use App\Models\UserAccess;
use App\Repositories\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class UserService extends BaseService
{
    /**
     * @var UserRepository
     */
    protected UserRepository $repository;

    /**
     * UserService constructor.
     *
     * @param UserRepository $repository
     */
    public function __construct(UserRepository $repository)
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
     * Найти клиентов по поисковому запросу
     *
     * @param string $searchTerm
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function search(string $searchTerm, int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Client::class, $clubId]);

        return $this->repository->search($searchTerm, $clubId);
    }

    /**
     * Фильтровать клиентов по возрасту
     *
     * @param string $ageRange
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function filterByAge(string $ageRange, int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Client::class, $clubId]);

        return $this->repository->filterByAge($ageRange, $clubId);
    }

    /**
     * Получить права доступа пользователя
     *
     * @param int $userId
     * @param int $clubId
     * @param int $authUserId
     * @return UserAccess|null
     */
    public function getPermissions(int $userId, int $clubId, int $authUserId): ?UserAccess
    {
        // // Gate::authorize('viewAny', [Client::class, $clubId]);

        return $this->repository->getPermissions($userId, $clubId);
    }

    /**
     * Создать заметку о клиенте
     *
     * @param array $data
     * @param int $clubId
     * @return ClientsNotes
     */
    public function createNote(array $data, int $clubId): ClientsNotes
    {
        // Gate::authorize('create', [Client::class, $clubId]);

        return $this->repository->createNote($data);
    }

    /**
     * Получить заметки о клиенте
     *
     * @param int $userId
     * @param int $clientId
     * @param int $clubId
     * @return Collection
     */
    public function getNotes(int $userId, int $clientId, int $clubId): Collection
    {
        // Gate::authorize('viewAny', [Client::class, $clubId]);

        return $this->repository->getNotes($userId, $clientId);
    }
}
