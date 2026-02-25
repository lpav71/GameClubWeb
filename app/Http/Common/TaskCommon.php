<?php

namespace App\Http\Common;

use App\Models\Task;
use App\Enums\TaskStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskCommon
{
    /**
     * Получить все задачи
     *
     * @param int $clubId
     * @param int $adminId
     * @return Collection
     */
    public static function getAll(int $clubId, int $adminId): Collection
    {
        return Task::query()
            ->where('task.admin_id', $adminId)
            ->where('task.club_id', $clubId)
            ->join('task_description', 'task.status', '=', 'task_description.id')
            ->leftJoin('users as users', 'task.admin_id', '=', 'users.id')
            ->leftJoin('users as employ', 'task.employ', '=', 'employ.id')
            ->select(
                'task.descript_admin',
                'task.id',
                'task.create_dt',
                'task.end_dt',
                'users.name',
                'employ.name as employ',
                'task.employ as executor_id',
                'users.name',
                'task_description.description',
                'task_description.color',
                'task_description.id as id_desk'
            )
            ->orderBy('task.create_dt')
            ->get();
    }
}
