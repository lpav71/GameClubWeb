<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\HistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistorySalesController extends Controller
{
    /**
     * @var HistoryService
     */
    protected HistoryService $historyService;

    /**
     * HistorySalesController constructor.
     *
     * @param HistoryService $historyService
     */
    public function __construct(HistoryService $historyService)
    {
        $this->historyService = $historyService;
    }

    /**
     * Получить историю продаж
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getsales(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $sales = $this->historyService->getSales(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($sales);
    }

    /**
     * Получить детали продажи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sale(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:cashbox,id',
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $saleDetails = $this->historyService->getSaleDetails(
            $request->id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($saleDetails);
    }
}
