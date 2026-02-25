<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * @var RegistrationService
     */
    protected RegistrationService $registrationService;

    /**
     * RegistrationController constructor.
     *
     * @param RegistrationService $registrationService
     */
    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    /**
     * Регистрация пользователя
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function registration(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'idUserSetting' => 'required|integer|exists:user_setting,id',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'login' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'firstName' => 'required|string|max:255',
            'middleName' => 'nullable|string|max:255',
            'birthDate' => 'nullable|date',
            'pass1' => 'required|string|min:6|max:255',
        ]);

        try {
            $this->registrationService->register(
                $request->only([
                    'email', 'club_id', 'login', 'phone',
                    'lastName', 'firstName', 'middleName',
                    'birthDate', 'pass1'
                ]),
                $request->idUserSetting,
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

    /**
     * Проверка email
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyEmail(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $exists = $this->registrationService->emailExists($request->email);

        if ($exists) {
            return response()->json([
                'status' => 'Email уже существует',
            ], 400);
        }

        return response()->json([
            'status' => 'OK',
        ]);
    }
}
