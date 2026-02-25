<?php

namespace App\Repositories;

use App\Models\Promo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PromoRepository extends BaseRepository
{
    /**
     * @return Promo
     */
    protected function setModel(): Promo
    {
        return new Promo();
    }

    /**
     * Получить все промокоды клуба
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
     * Найти активный промокод
     *
     * @param int $clubId
     * @param string $promoCode
     * @return object|null
     */
    public function findActive(int $clubId, string $promoCode): ?object
    {
        return DB::table('promo')
            ->where('date_stop', '>', DB::raw('NOW()'))
            ->whereColumn('activations', '<', 'max_activation')
            ->where('club_id', $clubId)
            ->where('promo', $promoCode)
            ->first();
    }

    /**
     * Получить детали активаций промокода
     *
     * @param int $promoId
     * @param int $clubId
     * @return Collection
     */
    public function getActivationDetails(int $promoId, int $clubId): Collection
    {
        return DB::table('promo_activation as t1')
            ->join('promo as t2', 't1.promo_id', '=', 't2.id')
            ->select('t1.date_d', 't2.promo', 't2.max_activation', 't2.num', 't2.activations')
            ->where('t1.promo_id', $promoId)
            ->where('t1.club_id', $clubId)
            ->get();
    }
}
