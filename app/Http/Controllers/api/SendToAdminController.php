<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\SendToAdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SendToAdminController extends Controller
{
    /**
     * @var SendToAdminService
     */
    protected SendToAdminService $sendToAdminService;

    /**
     * SendToAdminController constructor.
     *
     * @param SendToAdminService $sendToAdminService
     */
    public function __construct(SendToAdminService $sendToAdminService)
    {
        $this->sendToAdminService = $sendToAdminService;
    }

    /**
     * Получить сообщения для администратора
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMessage(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $messages = $this->sendToAdminService->getMessages(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($messages);
    }
}
