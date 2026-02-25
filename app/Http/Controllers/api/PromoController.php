<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\PromoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /**
     * @var PromoService
     */
    protected PromoService $promoService;

    /**
     * PromoController constructor.
     *
     * @param PromoService $promoService
     */
    public function __construct(PromoService $promoService)
    {
        $this->promoService = $promoService;
    }

    /**
     * Сохранить промокод
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function save(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'promo' => 'required|string|max:100',
            'description' => 'nullable|string|max:2000',
            'date_start' => 'required|date',
            'date_stop' => 'required|date|after:date_start',
            'max_activation' => 'nullable|integer|min:1',
            'num' => 'nullable|numeric|min:0',
        ]);

        try {
            $this->promoService->savePromo(
                $request->only([
                    'promo', 'description', 'date_start', 'date_stop',
                    'max_activation', 'num'
                ]),
                $request->club_id
            );

            return response()->json([
                'success' => true,
                'status' => 'OK',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Получить все промокоды клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function get(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $promocodes = $this->promoService->getForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($promocodes);
    }

    /**
     * Проверить промокод
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function codes(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'promo_code' => 'required|string|max:100',
        ]);

        $promo = $this->promoService->findActive(
            $request->club_id,
            $request->promo_code
        );

        return response()->json($promo ?: []);
    }

    /**
     * Получить детали активаций
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function details(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'promo_id' => 'required|integer|exists:promo,id',
        ]);

        $details = $this->promoService->getActivationDetails(
            $request->promo_id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($details);
    }
}
