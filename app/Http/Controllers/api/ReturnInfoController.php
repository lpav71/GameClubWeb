<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\ReturnInfoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReturnInfoController extends Controller
{
    /**
     * @var ReturnInfoService
     */
    protected ReturnInfoService $returnInfoService;

    /**
     * ReturnInfoController constructor.
     *
     * @param ReturnInfoService $returnInfoService
     */
    public function __construct(ReturnInfoService $returnInfoService)
    {
        $this->returnInfoService = $returnInfoService;
    }

    /**
     * Получить информацию о возвратах
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function info(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $info = $this->returnInfoService->getInfo(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($info);
    }

    /**
     * Фильтровать информацию о возвратах
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function filter(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'admin_id' => 'nullable|string',
        ]);

        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'admin_id' => $request->admin_id,
        ];

        $info = $this->returnInfoService->filter(
            $request->club_id,
            $filters,
            $request->user()?->id ?? 0
        );

        return response()->json($info);
    }
}
