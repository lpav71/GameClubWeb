<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\ExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /**
     * @var ExportService
     */
    protected ExportService $exportService;

    /**
     * ExportController constructor.
     *
     * @param ExportService $exportService
     */
    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Экспорт данных
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'collection' => 'required|array',
            'header' => 'required|string',
        ]);

        $headers = explode(',', $request->header);
        $fileName = md5(now()->toDateTimeString()) . '.csv';

        $collection = collect($request->collection);

        $this->exportService->exportToCsv($collection, $headers, $fileName);

        return response()->json([
            'success' => true,
            'file_name' => $fileName,
        ]);
    }

    /**
     * Экспорт клиентов
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function exportClients(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $clients = $this->exportService->exportClients(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        $fileName = md5(now()->toDateTimeString()) . '.csv';

        $this->exportService->exportToCsv($clients, [], $fileName);

        return response()->json([
            'success' => true,
            'file_name' => $fileName,
        ]);
    }

    /**
     * Импорт клиентов
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function importClients(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'filename' => 'required|string|max:500',
        ]);

        try {
            $count = $this->exportService->importClients(
                $request->filename,
                $request->club_id,
                $request->user()?->id ?? 0
            );

            return response()->json([
                'success' => true,
                'imported_count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
