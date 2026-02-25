<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * @var GameService
     */
    protected GameService $gameService;

    /**
     * GameController constructor.
     *
     * @param GameService $gameService
     */
    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    /**
     * Получить игры клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getGames(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $games = $this->gameService->getForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($games);
    }

    /**
     * Изменить статус игры
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function changeStatus(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:game,id',
            'club_id' => 'required|integer|exists:club,id',
            'status' => 'required|boolean',
        ]);

        $result = $this->gameService->updateStatus(
            $request->id,
            (bool) $request->status,
            $request->club_id
        );

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Поиск игр
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchGame(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $games = $this->gameService->search($request->name);

        return response()->json($games);
    }

    /**
     * Получить игру по ID
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getGameById(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:game,id',
        ]);

        $game = $this->gameService->find($request->id);

        return response()->json($game);
    }

    /**
     * Сохранить игру
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function saveGame(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'id' => 'nullable|integer|exists:game,id',
            'name' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:500',
            'param' => 'nullable|string|max:500',
            'steam_id' => 'nullable|string|max:100',
            'club_account' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'icon' => 'nullable|string|max:500',
            'type' => 'nullable|string|max:100',
        ]);

        try {
            $game = $this->gameService->saveGame(
                $request->only([
                    'id', 'name', 'link', 'param', 'steam_id',
                    'club_account', 'description', 'icon', 'type', 'map_comp_id'
                ]),
                $request->club_id
            );

            return response()->json([
                'success' => true,
                'data' => $game,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Добавить Steam аккаунт
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function addSteamAccount(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'gameName' => 'required|string|max:255',
            'steamId' => 'required|string|max:100',
            'steamLogin' => 'nullable|string|max:100',
            'steamPassword' => 'nullable|string|max:100',
        ]);

        try {
            $account = $this->gameService->addSteamAccount([
                'game' => $request->gameName,
                'steam_id' => $request->steamId,
                'login_steam' => $request->steamLogin,
                'pass_steam' => $request->steamPassword,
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
