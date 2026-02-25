<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\ZoneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    /**
     * @var ZoneService
     */
    protected ZoneService $zoneService;

    /**
     * ZoneController constructor.
     *
     * @param ZoneService $zoneService
     */
    public function __construct(ZoneService $zoneService)
    {
        $this->zoneService = $zoneService;
    }

    /**
     * Получить все зоны клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getZone(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $zone = $this->zoneService->getForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($zone);
    }

    /**
     * Добавить новую зону
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function addZone(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'zone_name' => 'required|string|max:255',
        ]);

        try {
            $zone = $this->zoneService->addZone(
                $request->zone_name,
                $request->club_id
            );

            return response()->json($zone);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
