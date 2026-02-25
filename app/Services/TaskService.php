<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Enums\TaskStatus;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class TaskService extends BaseService
{
    /**
     * @var TaskRepository
     */
    protected TaskRepository $repository;

    /**
     * TaskService constructor.
     *
     * @param TaskRepository $repository
     */
    public function __construct(TaskRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritDoc}
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * {@inheritDoc}
     */
    public function find(int $id): ?Task
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Task
    {
        return $this->repository->create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Получить задачи для администратора
     *
     * @param int $clubId
     * @param int $adminId
     * @return Collection
     */
    public function getForAdmin(int $clubId, int $adminId): Collection
    {
        // Gate::authorize('viewAny', [Task::class, $clubId]);

        return $this->repository->getWithStatuses($clubId, $adminId);
    }

    /**
     * Получить все задачи с деталями
     *
     * @param int $clubId
     * @param int $adminId
     * @return Collection
     */
    public function getAllWithDetails(int $clubId, int $adminId): Collection
    {
        // Gate::authorize('viewAny', [Task::class, $clubId]);

        return $this->repository->getAllWithDetails($clubId, $adminId);
    }

    /**
     * Создать задачу
     *
     * @param array $data
     * @return Task
     */
    public function createTask(array $data): Task
    {
        // Gate::authorize('create', [Task::class, $data['club_id']]);

        $datePublic = Carbon::parse($data['date_public']);
        $endDt = $datePublic->copy()
            ->addDays($data['days'] ?? 0)
            ->addHours($data['hours'] ?? 0);

        $taskData = [
            'descript_admin' => $data['descript_admin'],
            'create_dt' => $datePublic,
            'end_dt' => $endDt,
            'employ' => $data['executor'] ?? null,
            'admin_id' => $data['admin_id'],
            'club_id' => $data['club_id'],
            'status' => TaskStatus::NEW->value,
            'visible' => true,
        ];

        return $this->repository->create($taskData);
    }

    /**
     * Обновить задачу
     *
     * @param int $id
     * @param array $data
     * @return Task
     */
    public function updateTask(int $id, array $data): Task
    {
        $task = $this->repository->find($id);

        if (!$task) {
            throw new \Exception('Задача не найдена');
        }

        // Gate::authorize('update', $task);

        $datePublic = Carbon::parse($data['date_public']);
        $endDt = $datePublic->copy()
            ->addDays($data['days'] ?? 0)
            ->addHours($data['hours'] ?? 0);

        $task->update([
            'descript_admin' => $data['descript_admin'],
            'create_dt' => $datePublic,
            'end_dt' => $endDt,
            'employ' => $data['executor'] ?? null,
            'admin_id' => $data['admin_id'],
            'club_id' => $data['club_id'],
            'status' => TaskStatus::NEW->value,
        ]);

        return $task->fresh();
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
        $task = $this->repository->find($id);

        if (!$task) {
            return false;
        }

        // Gate::authorize('changeStatus', $task);

        return $this->repository->updateStatus($id, $statusId);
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
        return $this->repository->getNewTasksCount($clubId, $userId);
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
        return $this->repository->hideNotifications($clubId, $userId);
    }
}
