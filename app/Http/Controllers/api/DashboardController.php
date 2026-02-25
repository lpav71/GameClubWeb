<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * @var DashboardService
     */
    protected DashboardService $dashboardService;

    /**
     * DashboardController constructor.
     *
     * @param DashboardService $dashboardService
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Получить статистику
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function statistic(Request $request): JsonResponse
    {
        $request->validate([
            'admin' => 'required|integer|exists:users,id',
        ]);

        $statistics = $this->dashboardService->getStatistics($request->admin);

        return response()->json($statistics);
    }
}
