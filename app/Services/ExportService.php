<?php

namespace App\Services;

use App\Repositories\ExportRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class ExportService
{
    /**
     * @var ExportRepository
     */
    protected ExportRepository $repository;

    /**
     * ExportService constructor.
     *
     * @param ExportRepository $repository
     */
    public function __construct(ExportRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Экспорт данных в CSV
     *
     * @param Collection $collection
     * @param array $headers
     * @param string $fileName
     * @return string
     */
    public function exportToCsv(Collection $collection, array $headers, string $fileName): string
    {
        return $this->repository->exportToCsv($collection, $headers, $fileName);
    }

    /**
     * Экспорт клиентов
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function exportClients(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Client::class, $clubId]);

        return $this->repository->getClients($clubId);
    }

    /**
     * Импорт клиентов
     *
     * @param string $filePath
     * @param int $clubId
     * @param int $userId
     * @return int
     */
    public function importClients(string $filePath, int $clubId, int $userId): int
    {
        // Gate::authorize('create', [\App\Models\Client::class, $clubId]);

        return $this->repository->importClients($filePath, $clubId);
    }
}
