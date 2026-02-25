<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\UserInfoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    /**
     * @var UserInfoService
     */
    protected UserInfoService $userInfoService;

    /**
     * UserInfoController constructor.
     *
     * @param UserInfoService $userInfoService
     */
    public function __construct(UserInfoService $userInfoService)
    {
        $this->userInfoService = $userInfoService;
    }

    /**
     * Получить смены пользователя
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function shifts(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $shifts = $this->userInfoService->getUserShifts(
            $request->user_id,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($shifts);
    }
}
