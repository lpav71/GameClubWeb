<?php

namespace App\Repositories;

use App\Models\Task;
use App\Enums\TaskStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskRepository extends BaseRepository
{
    /**
     * @return Task
     */
    protected function setModel(): Task
    {
        return new Task();
    }

    /**
     * Получить задачи клуба для администратора
     *
     * @param int $clubId
     * @param int $adminId
     * @param array $statusIds
     * @return Collection
     */
    public function getForAdmin(int $clubId, int $adminId, array $statusIds = []): Collection
    {
        $query = $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('admin_id', $adminId);

        if (!empty($statusIds)) {
            $query->whereIn('status', $statusIds);
        }

        return $query->orderBy('create_dt')->get();
    }

    /**
     * Получить все задачи клуба с деталями
     *
     * @param int $clubId
     * @param int $adminId
     * @return Collection
     */
    public function getAllWithDetails(int $clubId, int $adminId): Collection
    {
        return $this->model->newQuery()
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
                'task_description.description',
                'task_description.color',
                'task_description.id as id_desk'
            )
            ->orderBy('task.create_dt')
            ->get();
    }

    /**
     * Получить задачи со статусами
     *
     * @param int $clubId
     * @param int $adminId
     * @return Collection
     */
    public function getWithStatuses(int $clubId, int $adminId): Collection
    {
        return $this->model->newQuery()
            ->select(
                'task.id',
                'club_id',
                'admin_id',
                'create_dt',
                'employ',
                'descript_admin',
                'color'
            )
            ->where('club_id', $clubId)
            ->where('admin_id', $adminId)
            ->join('task_description', 'task_description.id', '=', 'status')
            ->whereIn('status', TaskStatus::activeStatuses())
            ->orderBy('create_dt')
            ->get();
    }

    /**
     * Получить количество новых задач
     *
     * @param int $clubId
     * @param int $userId
     * @return int
     */
    public function getNewTasksCount(int $clubId, int $userId): int
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('visible', true)
            ->where('admin_id', $userId)
            ->count();
    }

    /**
     * Скрыть уведомления о задачах
     *
     * @param int $clubId
     * @param int $userId
     * @return int
     */
    public function hideNotifications(int $clubId, int $userId): int
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where('admin_id', $userId)
            ->update(['visible' => false]);
    }

    /**
     * Обновить статус задачи
     *
     * @param int $id
     * @param int $statusId
     * @return bool
     */
    public function updateStatus(int $id, int $statusId): bool
    {
        $task = $this->find($id);
        if (!$task) {
            return false;
        }
        $task->status = $statusId;
        return $task->save();
    }
}
