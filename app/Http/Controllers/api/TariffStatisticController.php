<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\TariffStatisticService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TariffStatisticController extends Controller
{
    /**
     * @var TariffStatisticService
     */
    protected TariffStatisticService $tariffStatisticService;

    /**
     * TariffStatisticController constructor.
     *
     * @param TariffStatisticService $tariffStatisticService
     */
    public function __construct(TariffStatisticService $tariffStatisticService)
    {
        $this->tariffStatisticService = $tariffStatisticService;
    }

    /**
     * Получить статистику по тарифам
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function statistic(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'id_zone' => 'required|integer',
            'time_start' => 'required|date',
            'time_stop' => 'required|date|after:time_start',
        ]);

        $statistics = $this->tariffStatisticService->getStatistics(
            $request->club_id,
            $request->id_zone,
            $request->time_start,
            $request->time_stop,
            $request->user()?->id ?? 0
        );

        return response()->json($statistics);
    }
}
