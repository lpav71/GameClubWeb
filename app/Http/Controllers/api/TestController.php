<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Common\Logger;
use App\Services\TestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * @var TestService
     */
    protected TestService $testService;

    /**
     * TestController constructor.
     *
     * @param TestService $testService
     */
    public function __construct(TestService $testService)
    {
        $this->testService = $testService;
    }

    /**
     * Получить статистику загруженности по времени суток
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function perday(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $statistics = $this->testService->getDailyStatistics(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($statistics);
    }

    /**
     * Получить данные от внешнего API
     *
     * @return JsonResponse
     */
    public function all(): JsonResponse
    {
        $data = $this->testService->getAllFromExternalApi();

        return response()->json($data);
    }

    /**
     * Тестовый метод для логирования
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function test(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'data' => 'nullable|array',
            'description' => 'nullable|string|max:500',
            'tab_name' => 'nullable|string|max:100',
        ]);

        $data = $request->data ?? ['user_id' => 3, 'action' => 'update'];
        $description = $request->description ?? 'Описание события';
        $tabName = $request->tab_name ?? 'warehouse';
        $userId = $request->user_id ?? 3;

        $result = Logger::create($data, $description, $tabName, $userId);

        return response()->json([
            'success' => (bool) $result,
        ]);
    }
}
