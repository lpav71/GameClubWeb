<?php

namespace App\Repositories;

use App\Models\Price;
use App\Models\Zone;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TariffRepository extends BaseRepository
{
    /**
     * @return Price
     */
    protected function setModel(): Price
    {
        return new Price();
    }

    /**
     * Получить тарифы клуба по типу
     *
     * @param int $clubId
     * @param int $tariffType
     * @return Collection
     */
    public function getByType(int $clubId, int $tariffType): Collection
    {
        return DB::table('price')
            ->select(
                'price',
                'tariff_type',
                DB::raw("to_char(time_start, 'HH24:MI') as time_start"),
                DB::raw("to_char(time_stop, 'HH24:MI') as time_stop"),
                'time_fixed',
                'name'
            )
            ->where('price.club_id', $clubId)
            ->where('tariff_type', $tariffType)
            ->get(); // Возвращает Illuminate\Support\Collection
    }

    /**
     * Сохранить тарифы
     *
     * @param array $data
     * @return bool
     */
    public function saveTariffs(array $data): bool
    {
        foreach ($data as $item) {
            $this->model->newQuery()->create($item);
        }
        return true;
    }

    /**
     * Получить зоны клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getZones(int $clubId): Collection
    {
        return Zone::where('club_id', $clubId)->get();
    }
}
