<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\CustomerPurchasesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerPurchasesController extends Controller
{
    /**
     * @var CustomerPurchasesService
     */
    protected CustomerPurchasesService $customerPurchasesService;

    /**
     * CustomerPurchasesController constructor.
     *
     * @param CustomerPurchasesService $customerPurchasesService
     */
    public function __construct(CustomerPurchasesService $customerPurchasesService)
    {
        $this->customerPurchasesService = $customerPurchasesService;
    }

    /**
     * Получить все покупки
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getPurchases(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $purchases = $this->customerPurchasesService->getAll(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($purchases);
    }

    /**
     * Фильтровать покупки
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
            'client_id' => 'nullable|string',
        ]);

        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'admin_id' => $request->admin_id,
            'client_id' => $request->client_id,
        ];

        $purchases = $this->customerPurchasesService->filter(
            $request->club_id,
            $filters,
            $request->user()?->id ?? 0
        );

        return response()->json($purchases);
    }

    /**
     * Получить детали покупки
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function details(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'id' => 'required|integer|exists:app_pay,id',
        ]);

        $details = $this->customerPurchasesService->getDetails(
            $request->id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($details);
    }

    /**
     * Обновить доставку
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function delivery(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:app_pay,id',
            'club_id' => 'required|integer|exists:club,id',
        ]);

        try {
            $result = $this->customerPurchasesService->updateDelivery(
                $request->id,
                $request->club_id,
                $request->user()?->id ?? 0
            );

            return response()->json([
                'success' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
