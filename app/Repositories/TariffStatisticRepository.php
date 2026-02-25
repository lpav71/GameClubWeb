<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TariffStatisticRepository
{
    /**
     * Получить статистику по тарифам
     *
     * @param int $clubId
     * @param int $zoneId
     * @param string $timeStart
     * @param string $timeStop
     * @return Collection
     */
    public function getStatistics(int $clubId, int $zoneId, string $timeStart, string $timeStop): Collection
    {
        $query = DB::table('booking as t1')
            ->leftJoin('price as t2', 't1.price_id', '=', 't2.id')
            ->join('zone as t3', function ($join) use ($clubId) {
                $join->on('t3.num', '=', 't2.id_zone')
                    ->where('t3.club_id', '=', $clubId);
            })
            ->select(
                't1.id_zone',
                DB::raw('count(t1.price_id)'),
                't2.name',
                't2.tariff_type',
                't2.week_day',
                't3.name as zone'
            )
            ->where('t1.club_id', $clubId)
            ->where('t1.time_start', '>', $timeStart)
            ->where('t1.time_start', '<', $timeStop);

        if ($zoneId > 0) {
            $query->where('t2.id_zone', $zoneId);
        }

        $query->groupBy('t1.id_zone', 't1.price_id', 't2.name', 't2.tariff_type', 't2.week_day', 't3.name');

        return $query->get();
    }
}
