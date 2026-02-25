<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\LicensesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LicensesController extends Controller
{
    /**
     * @var LicensesService
     */
    protected LicensesService $licensesService;

    /**
     * LicensesController constructor.
     *
     * @param LicensesService $licensesService
     */
    public function __construct(LicensesService $licensesService)
    {
        $this->licensesService = $licensesService;
    }

    /**
     * Получить лицензии
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function licenses(Request $request): JsonResponse
    {
        $licenses = $this->licensesService->getLicenses();

        return response()->json($licenses);
    }

    /**
     * Сохранить категорию
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function categorySave(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'category' => 'required|string|max:255',
            'steam_id' => 'nullable|string|max:100',
        ]);

        try {
            $account = $this->licensesService->saveCategory([
                'game' => $request->category,
                'steam_id' => $request->steam_id,
            ], $request->club_id);

            return response()->json([
                'success' => true,
                'id' => $account->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
