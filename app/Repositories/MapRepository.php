<?php

namespace App\Repositories;

use App\Models\Map;
use App\Models\Zone;
use App\Models\Game;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MapRepository extends BaseRepository
{
    /**
     * @return Map
     */
    protected function setModel(): Map
    {
        return new Map();
    }

    /**
     * Получить карту клуба с зонами
     *
     * @param int $clubId
     * @return array
     */
    public function getMapWithZones(int $clubId): array
    {
        $mapZone = DB::table('zone')
            ->rightJoin('map', function ($join) {
                $join->on('zone.club_id', '=', 'map.club_id')
                    ->on('zone.num', '=', 'map.zone');
            })
            ->where('map.club_id', '=', $clubId)
            ->orderBy('id_comp')
            ->get()
            ->toArray();

        $zone = Zone::where('club_id', $clubId)->get()->toArray();
        $map = Map::where('club_id', $clubId)->orderBy('id_comp')->get()->toArray();

        return [
            'zone' => $zone,
            'map' => $map,
            'mapZone' => $mapZone,
        ];
    }

    /**
     * Сохранить позицию компьютера
     *
     * @param int $comp
     * @param int $clubId
     * @param float $posX
     * @param float $posY
     * @return Map|null
     */
    public function savePosition(int $comp, int $clubId, float $posX, float $posY): ?Map
    {
        $map = $this->model->newQuery()
            ->where('id_comp', $comp)
            ->where('club_id', $clubId)
            ->first();

        if (!$map) {
            return null;
        }

        $map->pos_x = $posX;
        $map->pos_y = $posY;
        $map->save();

        return $map;
    }

    /**
     * Сохранить новую позицию
     *
     * @param array $data
     * @return Map
     */
    public function saveNewPosition(array $data): Map
    {
        return $this->model->newQuery()->create($data);
    }

    /**
     * Найти компьютеры для добавления
     *
     * @param int $clubId
     * @param int $zoneId
     * @return array
     */
    public function findPCForAdd(int $clubId, int $zoneId): array
    {
        $pcs = $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('zone', $zoneId)
            ->get();

        $comps = [];
        foreach ($pcs as $item) {
            $comps[] = [
                'club_id' => $clubId,
                'map_comp_id' => $item->id_comp,
            ];
        }

        if (!empty($comps)) {
            Game::insert($comps);
        }

        return $comps;
    }

    /**
     * Получить карту с ID пользователей
     *
     * @param int $clubId
     * @return Collection
     */
    public function getMapWithUserId(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->orderBy('id_comp')
            ->get();
    }

    /**
     * Отключить SOS
     *
     * @param int $id
     * @return int|null
     */
    public function stopSOS(int $id): ?int
    {
        $map = $this->find($id);

        if ($map) {
            $map->sos = false;
            $map->save();
            return $map->id;
        }

        return null;
    }
}
