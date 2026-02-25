<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Task;

class TaskPolicy extends BasePolicy
{
    /**
     * Проверка возможности просмотра задачи
     *
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function view(User $user, Task $task): bool
    {
        return $this->belongsToClub($user, $task->club_id)
            || $user->id === $task->admin_id
            || $user->id === $task->employ;
    }

    /**
     * Проверка возможности просмотра списка задач
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function viewAny(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId);
    }

    /**
     * Проверка возможности создания задачи
     *
     * @param User $user
     * @param int $clubId
     * @return bool
     */
    public function create(User $user, int $clubId): bool
    {
        return $this->belongsToClub($user, $clubId) && $this->isAdmin($user);
    }

    /**
     * Проверка возможности редактирования задачи
     *
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function update(User $user, Task $task): bool
    {
        return $this->belongsToClub($user, $task->club_id)
            && ($this->isAdmin($user) || $user->id === $task->admin_id);
    }

    /**
     * Проверка возможности изменения статуса задачи
     *
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function changeStatus(User $user, Task $task): bool
    {
        return $this->belongsToClub($user, $task->club_id)
            && ($this->isAdmin($user)
                || $user->id === $task->admin_id
                || $user->id === $task->employ);
    }
}
