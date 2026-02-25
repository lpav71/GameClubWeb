<?php

namespace App\Http\Controllers\WebHooks;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpenShiftRequest;
use App\Http\Requests\CloseShiftRequest;
use App\Services\ShiftService;
use Illuminate\Http\JsonResponse;

class ShiftController extends Controller
{
    /**
     * @var ShiftService
     */
    protected ShiftService $shiftService;

    /**
     * ShiftController constructor.
     *
     * @param ShiftService $shiftService
     */
    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    /**
     * Открыть смену
     *
     * @param OpenShiftRequest $request
     * @return JsonResponse
     */
    public function open(OpenShiftRequest $request): JsonResponse
    {
        try {
            $finance = $this->shiftService->openShift($request->validated());

            if (!$finance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Не удалось открыть смену',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'shift_id' => $finance->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка сервера: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Закрыть смену
     *
     * @param CloseShiftRequest $request
     * @return JsonResponse
     */
    public function close(CloseShiftRequest $request): JsonResponse
    {
        try {
            $result = $this->shiftService->closeShift($request->validated());

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Не удалось закрыть смену',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Смена закрыта',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка сервера: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Установить флаг открытия модального окна
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function openOpenModal(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'admin_id' => 'required|integer|exists:users,id',
        ]);

        $result = $this->shiftService->setOpenModalFlag($request->admin_id);

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Установить флаг закрытия модального окна
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function openCloseModal(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'admin_id' => 'required|integer|exists:users,id',
        ]);

        $result = $this->shiftService->setCloseModalFlag($request->admin_id);

        return response()->json([
            'success' => $result,
        ]);
    }
}
