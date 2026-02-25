<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\UserAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserAccessController extends Controller
{
    /**
     * @var UserAccessService
     */
    protected UserAccessService $userAccessService;

    /**
     * UserAccessController constructor.
     *
     * @param UserAccessService $userAccessService
     */
    public function __construct(UserAccessService $userAccessService)
    {
        $this->userAccessService = $userAccessService;
    }

    /**
     * Получить права доступа
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function accesses(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $accesses = $this->userAccessService->getAccesses(
            $request->user_id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($accesses);
    }

    /**
     * Обновить права доступа
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        try {
            $result = $this->userAccessService->updateAccess(
                $request->user_id,
                $request->club_id,
                $request->only([
                    'new_user', 'balance_money', 'balance_bonus',
                    'ret_money', 'ret_bonus', 'open_shift', 'close_shift',
                    'create_pc', 'create_zone', 'create_task', 'shop_pay',
                    'create_promo', 'create_game', 'del_game', 'edit_game',
                    'create_steam_acc', 'price_create', 'price_del'
                ]),
                $request->user()?->id ?? 0
            );

            return response()->json([
                'success' => $result,
                'status' => $result ? 'OK' : 'Error',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
