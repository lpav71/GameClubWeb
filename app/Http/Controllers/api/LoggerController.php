<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Common\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoggerController extends Controller
{
    /**
     * Создать запись в логе
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createLog(Request $request): JsonResponse
    {
        $request->validate([
            'data' => 'required|string',
            'description' => 'required|string|max:500',
            'tab_name' => 'required|string|max:100',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        try {
            $result = Logger::create(
                $request->data,
                $request->description,
                $request->tab_name,
                $request->user_id
            );

            return response()->json([
                'success' => (bool) $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
