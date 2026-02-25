<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClubAccessRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * @var UserService
     */
    protected UserService $userService;

    /**
     * UserController constructor.
     *
     * @param UserService $userService
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Найти пользователей
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function UsersFind(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user' => 'required|string|max:255',
        ]);

        $users = $this->userService->search(
            $request->user,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($users);
    }

    /**
     * Фильтр по возрасту
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function ageFilter(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'age' => 'required|in:0-12,12-16,16-18,18-24,25-29,30-999',
        ]);

        $clients = $this->userService->filterByAge(
            $request->age,
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($clients);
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

        // Если прав нет, возвращаем права по умолчанию (полный доступ для администратора)
        if (!$permissions) {
            $permissions = (object) [
                'club_id' => $request->club_id,
                'user_id' => $request->user_id,
                'create_zone' => true,
                'create_pc' => true,
                'delete_zone' => true,
                'delete_pc' => true,
                'balance_money' => true,
                'balance_bonus' => true,
            ];
        }

        return response()->json($permissions);
    }

    /**
     * Создать заметку
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sendNewMind(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
            'client_id' => 'required|integer|exists:clients,id',
            'note' => 'required|string|max:2000',
        ]);

        try {
            $note = $this->userService->createNote([
                'client_id' => $request->client_id,
                'user_id' => $request->user_id,
                'note' => $request->note,
            ], $request->club_id);

            return response()->json([
                'success' => true,
                'message' => 'Создано',
                'data' => $note,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Получить заметки
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getNotes(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
            'client_id' => 'required|integer|exists:clients,id',
        ]);

        $notes = $this->userService->getNotes(
            $request->user_id,
            $request->client_id,
            $request->club_id
        );

        return response()->json($notes);
    }
}
