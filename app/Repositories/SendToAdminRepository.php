<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SendToAdminRepository
{
    /**
     * Получить сообщения для администратора
     *
     * @param int $clubId
     * @return Collection
     */
    public function getMessages(int $clubId): Collection
    {
        return DB::table('send_to_admin')
            ->where('club_id', $clubId)
            ->get();
    }
}
