<?php

namespace App\Repositories;

use App\Models\AppPay;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CustomerPurchasesRepository
{
    /**
     * Получить все покупки
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAll(int $clubId): Collection
    {
        return DB::table('app_pay')
            ->select(
                'app_pay.id',
                DB::raw("to_char(pay_datetime, 'DD.MM.YYYY HH24:MI') As datetime"),
                'pay_type',
                'delivery',
                'delivery_complete',
                'product_num',
                'shift',
                'app_pay.amount',
                'users.name',
                'clients.login',
                'app_pay.comp_id'
            )
            ->join('users', 'app_pay.admin_id', '=', 'users.id')
            ->join('clients', 'app_pay.clients', '=', 'clients.id')
            ->where('app_pay.club_id', $clubId)
            ->orderBy('app_pay.pay_datetime', 'desc')
            ->get();
    }

    /**
     * Фильтровать покупки
     *
     * @param int $clubId
     * @param array $filters
     * @return Collection
     */
    public function filter(int $clubId, array $filters): Collection
    {
        $query = DB::table('app_pay')
            ->select(
                'app_pay.id',
                DB::raw("to_char(pay_datetime, 'DD.MM.YYYY HH24:MI') As datetime"),
                'pay_type',
                'delivery',
                'delivery_complete',
                'product_num',
                'shift',
                'app_pay.amount',
                'users.name',
                'clients.login',
                'app_pay.comp_id'
            )
            ->join('users', 'app_pay.admin_id', '=', 'users.id')
            ->join('clients', 'app_pay.clients', '=', 'clients.id')
            ->where('app_pay.club_id', $clubId);

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('app_pay.pay_datetime', [$filters['start_date'], $filters['end_date']]);
        }

        if (!empty($filters['admin_id']) && $filters['admin_id'] != '-1') {
            $query->where('users.id', $filters['admin_id']);
        }

        if (!empty($filters['client_id']) && $filters['client_id'] != '-1') {
            $query->where('clients.id', $filters['client_id']);
        }

        return $query->get();
    }

    /**
     * Получить детали покупки
     *
     * @param int $appPayId
     * @return Collection
     */
    public function getDetails(int $appPayId): Collection
    {
        return DB::table('app_pay_list as t1')
            ->join('store as t2', 't1.store_id', '=', 't2.id')
            ->select('t2.product', 't2.product_param', 't1.amount', 't1.num')
            ->where('t1.app_pay_id', $appPayId)
            ->get();
    }

    /**
     * Обновить доставку
     *
     * @param int $id
     * @return bool
     */
    public function updateDelivery(int $id): bool
    {
        $pay = AppPay::find($id);

        if (!$pay) {
            return false;
        }

        $pay->delivery_complete = true;
        $pay->delivery = false;
        $pay->pay_datetime = now();

        return $pay->save();
    }
}
