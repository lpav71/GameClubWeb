<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\ReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    /**
     * @var ReceiptService
     */
    protected ReceiptService $receiptService;

    /**
     * ReceiptController constructor.
     *
     * @param ReceiptService $receiptService
     */
    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }

    /**
     * Получить все накладные
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function allReceipts(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $receipts = $this->receiptService->getAllForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($receipts);
    }

    /**
     * Фильтровать накладные
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function filter(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'admin' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $filters = [
            'admin_id' => $request->admin,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        $receipts = $this->receiptService->filter(
            $request->club_id,
            $filters,
            $request->user()?->id ?? 0
        );

        return response()->json($receipts);
    }
}
