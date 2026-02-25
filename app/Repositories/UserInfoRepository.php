<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserInfoRepository
{
    /**
     * Получить смены пользователя
     *
     * @param int $userId
     * @return Collection
     */
    public function getUserShifts(int $userId): Collection
    {
        return DB::table('finance')
            ->join('users', 'finance.admin_id', '=', 'users.id')
            ->select(
                DB::raw("to_char(finance.open_shift, 'DD.MM.YYYY HH24:MI') AS open_shift"),
                DB::raw("to_char(finance.close_shift, 'DD.MM.YYYY HH24:MI') AS close_shift")
            )
            ->where('users.id', $userId)
            ->orderBy('finance.shift', 'DESC')
            ->get();
    }
}
