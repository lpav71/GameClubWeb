<?php

namespace App\Repositories;

use App\Models\ClubSteamAccount;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LicensesRepository extends BaseRepository
{
    /**
     * @return ClubSteamAccount
     */
    protected function setModel(): ClubSteamAccount
    {
        return new ClubSteamAccount();
    }

    /**
     * Получить лицензии Steam
     *
     * @return Collection
     */
    public function getLicenses(): Collection
    {
        return $this->model->newQuery()
            ->select(
                DB::raw('count(steam_id) as account'),
                'club_id',
                'steam_id',
                'game'
            )
            ->groupBy('club_id', 'steam_id', 'game')
            ->get();
    }

    /**
     * Сохранить категорию Steam
     *
     * @param array $data
     * @return ClubSteamAccount
     */
    public function saveCategory(array $data): ClubSteamAccount
    {
        return $this->model->newQuery()->create($data);
    }
}
