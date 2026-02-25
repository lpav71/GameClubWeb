<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MapPositionRequest;
use App\Services\MapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * @var MapService
     */
    protected MapService $mapService;

    /**
     * MapController constructor.
     *
     * @param MapService $mapService
     */
    public function __construct(MapService $mapService)
    {
        $this->mapService = $mapService;
    }

    /**
     * Сохранить позицию компьютера
     *
     * @param MapPositionRequest $request
     * @return JsonResponse
     */
    public function saveMapPosition(MapPositionRequest $request): JsonResponse
    {
        $result = $this->mapService->savePosition(
            $request->comp,
            $request->club_id,
            $request->pos_x,
            $request->pos_y
        );

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Получить позицию карты
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMapPosition(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $data = $this->mapService->getMapWithZones(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($data);
    }

    /**
     * Сохранить новую позицию
     *
     * @param MapPositionRequest $request
     * @return JsonResponse
     */
    public function saveNewPosition(MapPositionRequest $request): JsonResponse
    {
        try {
            $map = $this->mapService->saveNewPosition($request->validated());

            return response()->json([
                'success' => true,
                'data' => $map,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Найти компьютеры для добавления
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function findPCForAdd(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'zone' => 'required|integer|exists:zone,id',
        ]);

        $comps = $this->mapService->findPCForAdd(
            $request->club_id,
            $request->zone
        );

        return response()->json($comps);
    }

    /**
     * Получить карту с ID пользователей
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function mapUserId(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $map = $this->mapService->getMapWithUserId($request->club_id);

        return response()->json($map);
    }

    /**
     * Отключить SOS
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function stopSOS(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:map,id',
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $result = $this->mapService->stopSOS(
            $request->id,
            $request->club_id
        );

        return response()->json([
            'success' => $result !== null,
            'id' => $result,
        ]);
    }
}
