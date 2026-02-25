<?php

namespace App\Services;

use App\Repositories\TestRepository;
use Illuminate\Support\Facades\Gate;

class TestService
{
    /**
     * @var TestRepository
     */
    protected TestRepository $repository;

    /**
     * TestService constructor.
     *
     * @param TestRepository $repository
     */
    public function __construct(TestRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить статистику загруженности
     *
     * @param int $clubId
     * @param int $userId
     * @return array
     */
    public function getDailyStatistics(int $clubId, int $userId): array
    {
        // Gate::authorize('viewAny', [\App\Models\Booking::class, $clubId]);

        return $this->repository->getDailyStatistics($clubId);
    }

    /**
     * Получить данные от внешнего API
     *
     * @return array
     */
    public function getAllFromExternalApi(): array
    {
        return $this->repository->getAllFromExternalApi();
    }
}
