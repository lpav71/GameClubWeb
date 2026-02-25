<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClubAccessRequest;
use App\Services\UserGroupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserGroupController extends Controller
{
    /**
     * @var UserGroupService
     */
    protected UserGroupService $userGroupService;

    /**
     * UserGroupController constructor.
     *
     * @param UserGroupService $userGroupService
     */
    public function __construct(UserGroupService $userGroupService)
    {
        $this->userGroupService = $userGroupService;
    }

    /**
     * Получить группы пользователей
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getGroup(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $groups = $this->userGroupService->getForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($groups);
    }

    /**
     * Добавить группу пользователей
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function addUserGroup(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'name' => 'required|string|max:255',
            'discount' => 'nullable|numeric|min:0',
            'category' => 'required|in:all,goods,services,not',
            'amount' => 'nullable|numeric|min:0',
            'progress_return' => 'nullable|string|max:100',
        ]);

        $categoryMap = [
            'all' => ['category1' => true, 'category2' => true],
            'goods' => ['category1' => true, 'category2' => false],
            'services' => ['category1' => false, 'category2' => true],
            'not' => ['category1' => false, 'category2' => false],
        ];

        $categoryData = $categoryMap[$request->category];

        try {
            $group = $this->userGroupService->createGroup([
                'name' => $request->name,
                'discount' => $request->discount,
                'category1' => $categoryData['category1'],
                'category2' => $categoryData['category2'],
                'amount' => $request->amount,
                'progress_return' => $request->progress_return,
            ], $request->club_id);

            return response()->json($group);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Обновить группу
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function editGroupSave(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:user_group,id',
            'club_id' => 'required|integer|exists:club,id',
            'name' => 'required|string|max:255',
            'discount' => 'nullable|numeric|min:0',
            'amount' => 'nullable|numeric|min:0',
        ]);

        try {
            $result = $this->userGroupService->updateGroup($request->id, [
                'name' => $request->name,
                'discount' => $request->discount,
                'amount' => $request->amount,
            ], $request->club_id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'OK' : 'Error',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Удалить группу
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:user_group,id',
        ]);

        try {
            $result = $this->userGroupService->delete($request->id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Запись успешно удалена' : 'Ошибка удаления',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
