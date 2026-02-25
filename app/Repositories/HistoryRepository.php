<?php

namespace App\Repositories;

use App\Models\Cashbox;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HistoryRepository extends BaseRepository
{
    /**
     * @return Cashbox
     */
    protected function setModel(): Cashbox
    {
        return new Cashbox();
    }

    /**
     * Получить историю депозитов клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getDeposits(int $clubId): Collection
    {
        return DB::table('cashbox as t1')
            ->join('users as t2', 't1.admin_id', '=', 't2.id')
            ->join('clients as t3', 't1.user_id', '=', 't3.id')
            ->join('type_operation as t4', 't1.type_operation', '=', 't4.id')
            ->select(
                DB::raw("TO_CHAR(t1.dt_operation, 'DD.MM.YYYY HH24:MI') AS dt_operation"),
                't3.login',
                't2.name',
                't1.amount',
                't4.name as type'
            )
            ->where('t1.club_id', $clubId)
            ->get();
    }

    /**
     * Получить историю продаж
     *
     * @param int $clubId
     * @return Collection
     */
    public function getSales(int $clubId): Collection
    {
        return DB::table('cashbox as t1')
            ->leftJoin('users as t2', 't1.admin_id', '=', 't2.id')
            ->leftJoin('clients as t3', 't1.user_id', '=', 't3.id')
            ->leftJoin('type_operation as t4', 't1.type_operation', '=', 't4.id')
            ->select(
                't1.id',
                't2.name',
                't3.login',
                DB::raw("to_char(t1.dt_operation, 'DD.MM.YYYY HH24:MI') AS time"),
                't1.amount',
                't4.name AS bar',
                't1.shift'
            )
            ->where('t1.club_id', $clubId)
            ->where('t1.type_operation', 7)
            ->get();
    }

    /**
     * Получить детали продажи
     *
     * @param int $cashboxId
     * @return Collection
     */
    public function getSaleDetails(int $cashboxId): Collection
    {
        return DB::table('cashbox_list as t1')
            ->leftJoin('store as t2', 't1.product', '=', 't2.id')
            ->select(
                't2.product',
                't1.num',
                't1.price',
                DB::raw('t1.num * t1.price as total')
            )
            ->where('t1.cashbox_id', $cashboxId)
            ->get();
    }
}
