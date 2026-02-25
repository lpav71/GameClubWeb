<?php

namespace Tests\Unit\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Services\TaskService;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskService $taskService;
    protected TaskRepository $taskRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->taskRepository = new TaskRepository();
        $this->taskService = new TaskService($this->taskRepository);
    }

    public function test_can_create_task(): void
    {
        $data = [
            'club_id' => 1,
            'admin_id' => 1,
            'descript_admin' => 'Test task description',
            'date_public' => '2024-01-01 10:00:00',
            'days' => 1,
            'hours' => 0,
        ];

        $task = $this->taskService->createTask($data);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Test task description', $task->descript_admin);
        $this->assertEquals(TaskStatus::NEW->value, $task->status);
    }

    public function test_can_update_task_status(): void
    {
        $task = Task::create([
            'club_id' => 1,
            'admin_id' => 1,
            'descript_admin' => 'Test task',
            'status' => TaskStatus::NEW->value,
        ]);

        $result = $this->taskService->updateStatus($task->id, TaskStatus::IN_PROGRESS->value);

        $this->assertTrue($result);
        $this->assertEquals(TaskStatus::IN_PROGRESS->value, $task->fresh()->status);
    }

    public function test_get_new_tasks_count(): void
    {
        Task::create([
            'club_id' => 1,
            'admin_id' => 1,
            'descript_admin' => 'Test task 1',
            'status' => TaskStatus::NEW->value,
            'visible' => true,
        ]);

        $count = $this->taskService->getNewTasksCount(1, 1);

        $this->assertEquals(1, $count);
    }
}
