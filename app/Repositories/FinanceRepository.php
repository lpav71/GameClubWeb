<?php

namespace App\Repositories;

use App\Models\Finance;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FinanceRepository extends BaseRepository
{
    /**
     * @return Finance
     */
    protected function setModel(): Finance
    {
        return new Finance();
    }

    /**
     * Получить открытую смену клуба
     *
     * @param int $clubId
     * @return Finance|null
     */
    public function getOpenShift(int $clubId): ?Finance
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('status', true)
            ->first();
    }

    /**
     * Получить последнюю закрытую смену клуба
     *
     * @param int $clubId
     * @return Finance|null
     */
    public function getLastClosedShift(int $clubId): ?Finance
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('status', false)
            ->orderBy('close_shift', 'desc')
            ->first();
    }

    /**
     * Проверить наличие открытой смены
     *
     * @param int $clubId
     * @return bool
     */
    public function hasOpenShift(int $clubId): bool
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('status', true)
            ->exists();
    }

    /**
     * Получить все смены клуба с данными администратора
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAllWithAdminData(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->join('users', 'finance.admin_id', '=', 'users.id')
            ->select(
                'users.name',
                'shift',
                'open_shift',
                'close_shift',
                'cash',
                'cash_num',
                'nocash',
                'nocash_num',
                'bonus',
                'bonus_num',
                'return_cash',
                'return_cash_num',
                'return_nocash',
                'return_nocash_num',
                'shop_cash',
                'shop_cash_num',
                'shop_nocash',
                'shop_nocash_num',
                'status'
            )
            ->where('finance.club_id', $clubId)
            ->get();
    }

    /**
     * Фильтровать смены по параметрам
     *
     * @param int $clubId
     * @param array $filters
     * @return Collection
     */
    public function filter(int $clubId, array $filters): Collection
    {
        $query = $this->model->newQuery()
            ->join('users', 'finance.admin_id', '=', 'users.id')
            ->select(
                'users.name',
                'shift',
                'open_shift',
                'close_shift',
                'cash',
                'cash_num',
                'nocash',
                'nocash_num',
                'bonus',
                'bonus_num',
                'return_cash',
                'return_cash_num',
                'return_nocash',
                'return_nocash_num',
                'shop_cash',
                'shop_cash_num',
                'shop_nocash',
                'shop_nocash_num',
                'status'
            )
            ->where('finance.club_id', $clubId);

        if (!empty($filters['admin_id'])) {
            $query->where('finance.admin_id', $filters['admin_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('open_shift', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('open_shift', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Получить общую сумму за смену
     *
     * @param int $clubId
     * @return array
     */
    public function getTotals(int $clubId): array
    {
        $result = $this->model->newQuery()
            ->where('club_id', $clubId)
            ->select(
                DB::raw('SUM(cash + nocash) as total_cash'),
                DB::raw('SUM(bonus) as bonus')
            )
            ->first();

        return [
            'total_cash' => $result->total_cash ?? 0,
            'bonus' => $result->bonus ?? 0,
        ];
    }

    /**
     * Открыть смену
     *
     * @param array $data
     * @return Finance
     */
    public function openShift(array $data): Finance
    {
        return $this->model->newQuery()->create($data);
    }

    /**
     * Закрыть смену
     *
     * @param Finance $finance
     * @param array $data
     * @return bool
     */
    public function closeShift(Finance $finance, array $data): bool
    {
        $finance->status = false;
        $finance->fill($data);
        return $finance->save();
    }
}
