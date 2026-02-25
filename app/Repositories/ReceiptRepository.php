<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReceiptRepository
{
    /**
     * Получить все накладные клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAllForClub(int $clubId): Collection
    {
        return DB::table('store_create as t1')
            ->select(
                't2.name AS admin',
                't1.dt_create AS date',
                't1.num',
                't1.doc',
                't1.description',
                't3.product',
                't3.product_param'
            )
            ->join('users as t2', 't1.admin_id', '=', 't2.id')
            ->join('store as t3', 't1.store_id', '=', 't3.id')
            ->where('t1.club_id', $clubId)
            ->get();
    }

    /**
     * Фильтровать накладные
     *
     * @param int $clubId
     * @param array $filters
     * @return Collection
     */
    public function filter(int $clubId, array $filters): Collection
    {
        $query = DB::table('store_create as t1')
            ->select(
                't2.name AS admin',
                't1.dt_create AS date',
                't1.num',
                't1.doc',
                't1.description',
                't3.product',
                't3.product_param'
            )
            ->join('users as t2', 't1.admin_id', '=', 't2.id')
            ->join('store as t3', 't1.store_id', '=', 't3.id')
            ->where('t1.club_id', $clubId);

        if (!empty($filters['admin_id']) && $filters['admin_id'] != '-1') {
            $query->where('t2.id', $filters['admin_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('t1.dt_create', [$filters['start_date'], $filters['end_date']]);
        }

        return $query->get();
    }
}
