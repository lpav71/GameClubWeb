<?php

namespace App\Repositories;

use App\Models\Zone;
use Illuminate\Support\Collection;

class ZoneRepository extends BaseRepository
{
    /**
     * @return Zone
     */
    protected function setModel(): Zone
    {
        return new Zone();
    }

    /**
     * Получить все зоны клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getForClub(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->orderBy('num')
            ->get();
    }

    /**
     * Получить максимальный номер зоны
     *
     * @param int $clubId
     * @return int
     */
    public function getMaxNum(int $clubId): int
    {
        $result = $this->model->newQuery()
            ->where('club_id', $clubId)
            ->selectRaw('MAX(num) as max')
            ->first();

        return (int) ($result->max ?? 0);
    }
}
