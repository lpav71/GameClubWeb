<?php

namespace App\Repositories;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BookingRepository extends BaseRepository
{
    /**
     * @return Booking
     */
    protected function setModel(): Booking
    {
        return new Booking();
    }

    /**
     * Получить все бронирования клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAllForClub(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('booking.club_id', $clubId)
            ->where('clients.club_id', $clubId)
            ->where('zone.club_id', $clubId)
            ->where('price.club_id', $clubId)
            ->where('booking.status', 0)
            ->join('clients', 'booking.user_id', '=', 'clients.id')
            ->join('zone', 'booking.id_zone', '=', 'zone.id')
            ->join('price', 'booking.price_id', '=', 'price.id')
            ->select(
                'booking.id',
                'clients.phone',
                'clients.email',
                'price.name as tariff',
                'zone.name as zone',
                'booking.map_comp_id',
                'clients.login',
                DB::raw("to_char(booking.time_start, 'HH24:MI') as time_start"),
                DB::raw("to_char(booking.time_stop, 'DD.MM.YYYY') as date"),
                DB::raw("to_char(booking.time_stop, 'HH24:MI') as time_stop")
            )
            ->get();
    }

    /**
     * Отменить бронирование
     *
     * @param int $id
     * @return bool
     */
    public function cancel(int $id): bool
    {
        $booking = $this->find($id);
        if (!$booking) {
            return false;
        }
        $booking->status = 4;
        return $booking->save();
    }

    /**
     * Получить занятые компьютеры за период
     *
     * @param Carbon $timeStart
     * @param Carbon $timeStop
     * @param int $clubId
     * @return Collection
     */
    public function getBusyMaps(Carbon $timeStart, Carbon $timeStop, int $clubId): Collection
    {
        return DB::table('map as t1')
            ->leftJoin('booking as t2', 't1.id_comp', '=', 't2.map_comp_id')
            ->selectRaw('
                json_agg(row_to_json(row(t2.time_start, t2.time_stop, t2.user_id)) ORDER BY t2.time_start) AS fulldata,
                t1.id_comp,
                count(t1.club_id)
            ')
            ->where(function ($query) use ($timeStart, $timeStop, $clubId) {
                $query->where('t1.club_id', $clubId)
                    ->where('t2.time_start', '>=', $timeStart)
                    ->where('t2.time_start', '<=', $timeStop);
            })
            ->orWhere(function ($query) use ($clubId) {
                $query->where('t1.club_id', $clubId)
                    ->whereNull('t2.time_start')
                    ->whereNull('t2.club_id');
            })
            ->groupBy('t1.id_comp')
            ->orderBy('t1.id_comp')
            ->get();
    }

    /**
     * Получить количество бронирований по времени
     *
     * @param Carbon $now
     * @param int $clubId
     * @return int
     */
    public function getCountPerHour(Carbon $now, int $clubId): int
    {
        $bookings = DB::table('booking')
            ->select(DB::raw('COUNT(*) as count'))
            ->where(function ($query) use ($now, $clubId) {
                $query->where('time_start', '<=', $now)
                    ->where('time_stop', '>=', $now)
                    ->where('club_id', $clubId);
            })
            ->groupBy('map_comp_id')
            ->get();

        return $bookings->count();
    }

    /**
     * Получить статистику бронирований по тарифам
     *
     * @param int $clubId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     * @return Collection
     */
    public function getTariffStatistics(int $clubId, ?string $dateFrom = null, ?string $dateTo = null): Collection
    {
        $query = DB::table('booking as t1')
            ->join('price as t2', 't1.price_id', '=', 't2.id')
            ->join('zone as t3', 't1.id_zone', '=', 't3.id');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('t1.time_start', [$dateFrom, $dateTo]);
        }

        return $query->select(
                't1.id_zone',
                DB::raw('count(t1.price_id)'),
                't2.name',
                't2.tariff_type',
                't2.week_day',
                't3.name as zone'
            )
            ->where('t1.club_id', $clubId)
            ->groupBy('t1.id_zone', 't2.name', 't2.tariff_type', 't2.week_day', 't3.name')
            ->get();
    }
}
