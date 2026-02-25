<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\ClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * @var ClientService
     */
    protected ClientService $clientService;

    /**
     * ClientController constructor.
     *
     * @param ClientService $clientService
     */
    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    /**
     * Получить всех клиентов клуба
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getClients(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $clients = $this->clientService->getForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($clients);
    }

    /**
     * Получить логин клиента
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getLogin(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:clients,id',
        ]);

        $login = $this->clientService->getLoginById($request->user_id);

        return response()->json(['login' => $login]);
    }
}
