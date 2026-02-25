<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\HistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryDepositsController extends Controller
{
    /**
     * @var HistoryService
     */
    protected HistoryService $historyService;

    /**
     * HistoryDepositsController constructor.
     *
     * @param HistoryService $historyService
     */
    public function __construct(HistoryService $historyService)
    {
        $this->historyService = $historyService;
    }

    /**
     * Получить историю депозитов
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getDeposits(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $deposits = $this->historyService->getDeposits(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($deposits);
    }
}
