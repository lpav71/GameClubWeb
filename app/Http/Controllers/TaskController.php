<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected TaskService $taskService;

    /**
     * @param TaskService $taskService
     */
    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Показать страницу задач
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $club_id = $user->club_id;
        $admin_id = $user->id;

        $tasks = $this->taskService->getAllWithDetails(
            clubId: $club_id,
            adminId: $admin_id
        );

        return view('task.index', compact('club_id', 'admin_id', 'tasks'));
    }
}
