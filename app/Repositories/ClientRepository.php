<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClientRepository extends BaseRepository
{
    /**
     * @return Client
     */
    protected function setModel(): Client
    {
        return new Client();
    }

    /**
     * Получить всех клиентов клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getForClub(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->get();
    }

    /**
     * Получить логин клиента по ID
     *
     * @param int $clientId
     * @return string|null
     */
    public function getLoginById(int $clientId): ?string
    {
        $result = DB::table('clients')
            ->where('id', $clientId)
            ->first('login');

        return $result?->login;
    }
}
