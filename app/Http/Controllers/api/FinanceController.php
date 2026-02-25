<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FinanceRequest;
use App\Http\Resources\FinanceResource;
use App\Services\FinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    /**
     * @var FinanceService
     */
    protected FinanceService $financeService;

    /**
     * FinanceController constructor.
     *
     * @param FinanceService $financeService
     */
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    /**
     * Получить данные о смене
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getSmena(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $data = $this->financeService->getShiftData($request->club_id);

        return response()->json($data);
    }

    /**
     * Проверить статус смены
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function findOpenShift(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $data = $this->financeService->checkShiftStatus($request->club_id);

        return response()->json($data);
    }

    /**
     * Получить все финансы клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllFinance(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $finance = $this->financeService->getAllFinance(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($finance);
    }

    /**
     * Фильтровать финансы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function filterFinance(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'admin_id' => 'nullable|integer|exists:users,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $filters = $request->only(['admin_id', 'date_from', 'date_to']);
        $finance = $this->financeService->filterFinance($request->club_id, $filters);

        return response()->json($finance);
    }

    /**
     * Получить администраторов клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAdmins(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $admins = $this->financeService->getAdmins($request->club_id);

        return response()->json($admins);
    }

    /**
     * Получить клиентов клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getClients(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $clients = $this->financeService->getClients($request->club_id);

        return response()->json($clients);
    }

    /**
     * Получить данные для диаграммы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function diagramCalc(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $data = $this->financeService->getDiagramData($request->club_id);

        return response()->json($data);
    }

    /**
     * Проверить возможность открытия смены
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyOpenShift(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $message = $this->financeService->verifyOpenShift($request->club_id);

        return response()->json(['message' => $message]);
    }

    /**
     * Проверить возможность закрытия смены
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyCloseShift(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $message = $this->financeService->verifyCloseShift($request->club_id);

        return response()->json(['message' => $message]);
    }

    /**
     * Получить данные для модального окна финансов
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function financeModalData(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        // TODO: Реализовать метод в сервисе
        return response()->json([]);
    }

    /**
     * Закрыть окно оплаты
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function closePaymentWindow(Request $request): JsonResponse
    {
        // TODO: Реализовать метод
        return response()->json(['status' => 'OK']);
    }

    /**
     * Отправить сообщение
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sendMassage(Request $request): JsonResponse
    {
        // TODO: Переименовать в sendMessage и реализовать
        return response()->json(['status' => 'OK']);
    }
}
