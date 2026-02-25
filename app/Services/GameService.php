<?php

namespace App\Services;

use App\Models\ClubSteamAccount;
use App\Models\Game;
use App\Repositories\GameRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class GameService extends BaseService
{
    /**
     * @var GameRepository
     */
    protected GameRepository $repository;

    /**
     * GameService constructor.
     *
     * @param GameRepository $repository
     */
    public function __construct(GameRepository $repository)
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
    public function find(int $id): ?Game
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Game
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
     * Получить игры клуба
     *
     * @param int $clubId
     * @param int $userId
     * @param int $mapCompId
     * @return Collection
     */
    public function getForClub(int $clubId, int $userId, int $mapCompId = 1): Collection
    {
        // Gate::authorize('viewAny', [Game::class, $clubId]);

        return $this->repository->getForClub($clubId, $mapCompId);
    }

    /**
     * Обновить статус игры
     *
     * @param int $id
     * @param bool $status
     * @param int $clubId
     * @return bool
     */
    public function updateStatus(int $id, bool $status, int $clubId): bool
    {
        $game = $this->repository->find($id);

        if (!$game || $game->club_id !== $clubId) {
            return false;
        }

        // Gate::authorize('update', $game);

        return $this->repository->updateStatus($id, $status);
    }

    /**
     * Найти игры
     *
     * @param string $searchTerm
     * @return Collection
     */
    public function search(string $searchTerm): Collection
    {
        return $this->repository->search($searchTerm);
    }

    /**
     * Сохранить игру
     *
     * @param array $data
     * @param int $clubId
     * @return Game
     */
    public function saveGame(array $data, int $clubId): Game
    {
        // Gate::authorize(empty($data['id']) ? 'create' : 'update', [Game::class, $clubId]);

        if (empty($data['id'])) {
            $data['club_id'] = $clubId;
            $data['map_comp_id'] = $data['map_comp_id'] ?? 1;
        }

        return $this->repository->saveGame($data);
    }

    /**
     * Добавить Steam аккаунт
     *
     * @param array $data
     * @param int $clubId
     * @return ClubSteamAccount
     */
    public function addSteamAccount(array $data, int $clubId): ClubSteamAccount
    {
        // Gate::authorize('create', [ClubSteamAccount::class, $clubId]);

        $data['club_id'] = $clubId;

        return $this->repository->addSteamAccount($data);
    }
}
