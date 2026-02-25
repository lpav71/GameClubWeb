<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class DashboardRepository
{
    /**
     * Получить статистику для дашборда
     *
     * @param int $adminId
     * @return array
     */
    public function getStatistics(int $adminId): array
    {
        $totalRevenue = DB::table('cashbox')
            ->select(DB::raw('sum(amount) as sum'))
            ->where('admin_id', $adminId)
            ->whereIn('type_operation', [1, 2, 7, 8])
            ->first();

        $incomeFromPC = DB::table('cashbox')
            ->select(DB::raw('sum(amount) as sum'))
            ->where('admin_id', $adminId)
            ->whereIn('type_operation', [1, 2])
            ->first();

        $incomeFromGoods = DB::table('cashbox')
            ->select(DB::raw('sum(amount) as sum'))
            ->where('admin_id', $adminId)
            ->whereIn('type_operation', [7, 8])
            ->first();

        $averageRevenue = DB::table('cashbox')
            ->select(DB::raw('round(sum(amount)/count(id), 2) as sum'))
            ->where('admin_id', $adminId)
            ->whereIn('type_operation', [1, 2, 7, 8])
            ->first();

        return [
            'TotalRevenue' => $totalRevenue?->sum ?? 0,
            'IncomeFromPC' => $incomeFromPC?->sum ?? 0,
            'IncomeFromGoods' => $incomeFromGoods?->sum ?? 0,
            'RevenueFromConsoles' => 0,
            'AverageRevenueAdministrator' => $averageRevenue?->sum ?? 0,
        ];
    }
}
