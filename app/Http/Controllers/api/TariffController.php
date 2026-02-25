<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\TariffService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TariffController extends Controller
{
    /**
     * @var TariffService
     */
    protected TariffService $tariffService;

    /**
     * TariffController constructor.
     *
     * @param TariffService $tariffService
     */
    public function __construct(TariffService $tariffService)
    {
        $this->tariffService = $tariffService;
    }

    /**
     * Получить тарифы типа 0 (почасовые)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getTariff0(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $tariff = $this->tariffService->getByType(
            $request->club_id,
            0,
            $request->user()?->id ?? 0
        );

        return response()->json($tariff);
    }

    /**
     * Получить тарифы типа 1 (фиксированные)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getTariff1(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $tariff = $this->tariffService->getByType(
            $request->club_id,
            1,
            $request->user()?->id ?? 0
        );

        return response()->json($tariff);
    }

    /**
     * Сохранить тарифы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function save(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'name' => 'required|string|max:255',
            'week_day' => 'nullable|string|max:50',
            'id_zone' => 'required|integer|exists:zone,id',
            'booking_alive' => 'nullable|boolean',
            'add_block' => 'required|array|min:1',
        ]);

        $addBlock = json_decode($request->add_block, true);

        if (empty($addBlock)) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка: неверный запрос',
            ], 400);
        }

        try {
            DB::transaction(function () use ($request, $addBlock) {
                $tariffData = [];

                foreach ($addBlock as $block) {
                    $timeFixed = empty($block['time_fixed']) ? null : $block['time_fixed'];
                    $duration = empty($block['duration']) ? 0 : (int) $block['duration'];

                    $tariffType = ($duration === 0 && $timeFixed === null) ? 0 : 1;

                    $tariffData[] = [
                        'club_id' => $request->club_id,
                        'name' => $request->name,
                        'week_day' => $request->week_day,
                        'id_zone' => $request->id_zone,
                        'booking_alive' => $request->booking_alive,
                        'time_start' => $block['time_start'],
                        'time_stop' => $block['time_stop'],
                        'price' => $block['price'],
                        'time_fixed' => $timeFixed,
                        'duration' => $duration,
                        'tariff_type' => $tariffType,
                    ];
                }

                $this->tariffService->saveTariffs($tariffData, $request->club_id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Успех',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Получить зоны клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function zone(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $zones = $this->tariffService->getZones(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($zones);
    }
}
