<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\SoundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SoundController extends Controller
{
    /**
     * @var SoundService
     */
    protected SoundService $soundService;

    /**
     * SoundController constructor.
     *
     * @param SoundService $soundService
     */
    public function __construct(SoundService $soundService)
    {
        $this->soundService = $soundService;
    }

    /**
     * Загрузить звуковые файлы
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'sound1' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound2' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound3' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound4' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound5' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound6' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound7' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound8' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
            'sound9' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
        ]);

        try {
            $sounds = [];
            for ($i = 1; $i <= 9; $i++) {
                $key = 'sound' . $i;
                if ($request->hasFile($key)) {
                    $sounds[$key] = $request->file($key);
                }
            }

            $result = $this->soundService->uploadSounds(
                $request->club_id,
                $sounds,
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
