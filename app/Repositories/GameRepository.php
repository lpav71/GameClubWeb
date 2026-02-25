<?php

namespace App\Repositories;

use App\Models\Game;
use App\Models\ClubSteamAccount;
use Illuminate\Support\Collection;

class GameRepository extends BaseRepository
{
    /**
     * @return Game
     */
    protected function setModel(): Game
    {
        return new Game();
    }

    /**
     * Получить игры клуба
     *
     * @param int $clubId
     * @param int $mapCompId
     * @return Collection
     */
    public function getForClub(int $clubId, int $mapCompId = 1): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('map_comp_id', $mapCompId)
            ->orderBy('id')
            ->get();
    }

    /**
     * Обновить статус игры
     *
     * @param int $id
     * @param bool $status
     * @return bool
     */
    public function updateStatus(int $id, bool $status): bool
    {
        $game = $this->find($id);
        if (!$game) {
            return false;
        }
        $game->status = $status;
        return $game->save();
    }

    /**
     * Найти игры по названию или описанию
     *
     * @param string $searchTerm
     * @return Collection
     */
    public function search(string $searchTerm): Collection
    {
        return $this->model->newQuery()
            ->where('name', 'ILIKE', "%{$searchTerm}%")
            ->orWhere('description', 'ILIKE', "%{$searchTerm}%")
            ->get();
    }

    /**
     * Сохранить игру
     *
     * @param array $data
     * @return Game
     */
    public function saveGame(array $data): Game
    {
        if (!empty($data['id'])) {
            $game = $this->find($data['id']);
            if (!$game) {
                throw new \Exception('Игра не найдена');
            }
            $game->fill($data);
            $game->save();
            return $game;
        }

        return $this->model->newQuery()->create($data);
    }

    /**
     * Добавить Steam аккаунт
     *
     * @param array $data
     * @return ClubSteamAccount
     */
    public function addSteamAccount(array $data): ClubSteamAccount
    {
        return ClubSteamAccount::create($data);
    }
}
