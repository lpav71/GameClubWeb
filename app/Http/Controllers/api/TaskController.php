<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * @var TaskService
     */
    protected TaskService $taskService;

    /**
     * TaskController constructor.
     *
     * @param TaskService $taskService
     */
    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Получить задачи для администратора
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function tasks(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'admin_id' => 'required|integer|exists:users,id',
        ]);

        $tasks = $this->taskService->getForAdmin(
            $request->club_id,
            $request->admin_id
        );

        return response()->json($tasks);
    }

    /**
     * Получить все задачи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getTasks(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'admin_id' => 'required|integer|exists:users,id',
        ]);

        $tasks = $this->taskService->getAllWithDetails(
            $request->club_id,
            $request->admin_id
        );

        return response()->json($tasks);
    }

    /**
     * Получить всех пользователей клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function users(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $users = \App\Models\User::where('club_id', $request->club_id)->get();

        return response()->json($users);
    }

    /**
     * Создать задачу
     *
     * @param TaskRequest $request
     * @return JsonResponse
     */
    public function saveAddModal(TaskRequest $request): JsonResponse
    {
        try {
            $task = $this->taskService->createTask($request->validated());

            return response()->json([
                'success' => true,
                'data' => $task,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Обновить задачу
     *
     * @param TaskRequest $request
     * @return JsonResponse
     */
    public function saveEditModal(TaskRequest $request): JsonResponse
    {
        $request->validate([
            'id_task' => 'required|integer|exists:task,id',
        ]);

        try {
            $task = $this->taskService->updateTask(
                $request->id_task,
                $request->validated()
            );

            return response()->json([
                'success' => true,
                'data' => $task,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Получить новый статус
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getNewStatus(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:task_description,id',
        ]);

        $status = \App\Models\TaskDescription::find($request->id);

        return response()->json($status);
    }

    /**
     * Обновить статус задачи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function saveNewStatus(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:task,id',
            'id_desk' => 'required|integer|exists:task_description,id',
        ]);

        $result = $this->taskService->updateStatus(
            $request->id,
            $request->id_desk
        );

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Получить все задачи (альтернативный метод)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function allTasks(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'admin_id' => 'required|integer|exists:users,id',
        ]);

        $tasks = $this->taskService->getAllWithDetails(
            $request->club_id,
            $request->admin_id
        );

        return response()->json($tasks);
    }

    /**
     * Получить количество новых задач
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getNewTask(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $count = $this->taskService->getNewTasksCount(
            $request->club_id,
            $request->user_id
        );

        return response()->json(['count' => $count]);
    }

    /**
     * Скрыть уведомления
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function unvisibleToast(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $result = $this->taskService->hideNotifications(
            $request->club_id,
            $request->user_id
        );

        return response()->json(['result' => $result]);
    }
}
