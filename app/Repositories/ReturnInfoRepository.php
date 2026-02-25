<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReturnInfoRepository
{
    /**
     * Получить информацию о возвратах
     *
     * @param int $clubId
     * @return Collection
     */
    public function getInfo(int $clubId): Collection
    {
        return DB::table('store_out as t1')
            ->select(
                't2.product',
                't2.product_param',
                't1.num',
                DB::raw("to_char(t1.dateout, 'DD.MM.YYYY HH24:MI') As dateout"),
                't3.name as admin',
                't4.name as reason'
            )
            ->join('store as t2', 't1.store_id', '=', 't2.id')
            ->join('users as t3', 't1.admin', '=', 't3.id')
            ->join('store_operation_type as t4', 't1.store_operation_type_id', '=', 't4.id')
            ->where('t1.club_id', $clubId)
            ->get();
    }

    /**
     * Фильтровать информацию о возвратах
     *
     * @param int $clubId
     * @param array $filters
     * @return Collection
     */
    public function filter(int $clubId, array $filters): Collection
    {
        $query = DB::table('store_out as t1')
            ->select(
                't2.product',
                't2.product_param',
                't1.num',
                DB::raw("to_char(t1.dateout, 'DD.MM.YYYY HH24:MI') As dateout"),
                't3.name as admin',
                't4.name as reason'
            )
            ->join('store as t2', 't1.store_id', '=', 't2.id')
            ->join('users as t3', 't1.admin', '=', 't3.id')
            ->join('store_operation_type as t4', 't1.store_operation_type_id', '=', 't4.id')
            ->where('t1.club_id', $clubId);

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('t1.dateout', [$filters['start_date'], $filters['end_date']]);
        }

        if (!empty($filters['admin_id']) && $filters['admin_id'] != '-1') {
            $query->where('t3.id', $filters['admin_id']);
        }

        return $query->get();
    }
}
