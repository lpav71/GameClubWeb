<?php

namespace App\Repositories;

use App\Models\Client;
use App\Models\ClientsNotes;
use App\Models\UserAccess;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseRepository
{
    /**
     * @return Client
     */
    protected function setModel(): Client
    {
        return new Client();
    }

    /**
     * Найти клиентов по поисковому запросу
     *
     * @param string $searchTerm
     * @param int $clubId
     * @return Collection
     */
    public function search(string $searchTerm, int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('login', 'ILIKE', "%{$searchTerm}%")
            ->where('club_id', $clubId)
            ->get();
    }

    /**
     * Фильтровать клиентов по возрасту
     *
     * @param string $ageRange
     * @param int $clubId
     * @return Collection
     */
    public function filterByAge(string $ageRange, int $clubId): Collection
    {
        $query = $this->model->newQuery()->where('club_id', $clubId);

        $ageRanges = [
            '0-12' => "age(bday) < '12 years'",
            '12-16' => "age(bday) BETWEEN '12 years' AND '16 years'",
            '16-18' => "age(bday) BETWEEN '16 years' AND '18 years'",
            '18-24' => "age(bday) BETWEEN '18 years' AND '24 years'",
            '25-29' => "age(bday) BETWEEN '25 years' AND '29 years'",
            '30-999' => "age(bday) > '30 years'",
        ];

        if (isset($ageRanges[$ageRange])) {
            $query->whereRaw($ageRanges[$ageRange]);
        }

        return $query->get();
    }

    /**
     * Получить права доступа пользователя
     *
     * @param int $userId
     * @param int $clubId
     * @return UserAccess|null
     */
    public function getPermissions(int $userId, int $clubId): ?UserAccess
    {
        return UserAccess::where('club_id', $clubId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Создать заметку о клиенте
     *
     * @param array $data
     * @return ClientsNotes
     */
    public function createNote(array $data): ClientsNotes
    {
        return ClientsNotes::create($data);
    }

    /**
     * Получить заметки о клиенте
     *
     * @param int $userId
     * @param int $clientId
     * @return Collection
     */
    public function getNotes(int $userId, int $clientId): Collection
    {
        return ClientsNotes::where('user_id', $userId)
            ->where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Найти клиента по логину
     *
     * @param string $login
     * @param int $clubId
     * @return Client|null
     */
    public function findByLogin(string $login, int $clubId): ?Client
    {
        return $this->model->newQuery()
            ->where('login', $login)
            ->where('club_id', $clubId)
            ->first();
    }
}
