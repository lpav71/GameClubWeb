<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClubAccessRequest;
use App\Services\PositionService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * @var PositionService
     */
    protected PositionService $positionService;

    /**
     * @var UserService
     */
    protected UserService $userService;

    /**
     * PositionController constructor.
     *
     * @param PositionService $positionService
     * @param UserService $userService
     */
    public function __construct(PositionService $positionService, UserService $userService)
    {
        $this->positionService = $positionService;
        $this->userService = $userService;
    }

    /**
     * Получить права доступа
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getPermisions(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $permissions = $this->userService->getPermissions(
            $request->user_id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($permissions);
    }

    /**
     * Получить пользователей с позициями
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getUsers(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $users = $this->positionService->getUsersWithPositions(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($users);
    }

    /**
     * Получить позиции
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getPositions(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $positions = $this->positionService->getPositions(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($positions);
    }

    /**
     * Отправить приглашение
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function SendInvitation(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'email' => 'required|email|max:255',
            'rate' => 'nullable|numeric|min:0',
            'rate_percent' => 'nullable|numeric|min:0|max:100',
            'work_experience' => 'nullable|string|max:500',
        ]);

        try {
            $result = $this->positionService->sendInvitation(
                $request->only(['email', 'rate', 'rate_percent', 'work_experience']),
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
}
