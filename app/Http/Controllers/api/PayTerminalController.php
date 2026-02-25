<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\PayTerminalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayTerminalController extends Controller
{
    /**
     * @var PayTerminalService
     */
    protected PayTerminalService $payTerminalService;

    /**
     * PayTerminalController constructor.
     *
     * @param PayTerminalService $payTerminalService
     */
    public function __construct(PayTerminalService $payTerminalService)
    {
        $this->payTerminalService = $payTerminalService;
    }

    /**
     * Получить типы касс
     *
     * @return JsonResponse
     */
    public function cashboxType(): JsonResponse
    {
        $types = $this->payTerminalService->getCashboxTypes();

        return response()->json($types);
    }

    /**
     * Получить типы подключения
     *
     * @return JsonResponse
     */
    public function cashboxConnectType(): JsonResponse
    {
        $types = $this->payTerminalService->getCashboxConnectTypes();

        return response()->json($types);
    }

    /**
     * Сохранить настройки кассы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function save(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'cashbox_type' => 'nullable|string|max:100',
            'cashbox_connect_type' => 'nullable|string|max:100',
            'terminal_type' => 'nullable|string|max:100',
            'terminal_soft' => 'nullable|string|max:100',
            'cashbox_connect_address' => 'nullable|string|max:500',
        ]);

        try {
            $setting = $this->payTerminalService->saveSettings(
                $request->only([
                    'cashbox_type',
                    'cashbox_connect_type',
                    'terminal_type',
                    'terminal_soft',
                    'cashbox_connect_address',
                ]),
                $request->club_id
            );

            return response()->json([
                'success' => true,
                'id' => $setting->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Получить настройки кассы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function setting(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $setting = $this->payTerminalService->getSettings(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($setting);
    }
}
