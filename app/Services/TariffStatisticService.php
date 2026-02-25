<?php

namespace App\Services;

use App\Repositories\TariffStatisticRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class TariffStatisticService
{
    /**
     * @var TariffStatisticRepository
     */
    protected TariffStatisticRepository $repository;

    /**
     * TariffStatisticService constructor.
     *
     * @param TariffStatisticRepository $repository
     */
    public function __construct(TariffStatisticRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить статистику по тарифам
     *
     * @param int $clubId
     * @param int $zoneId
     * @param string $timeStart
     * @param string $timeStop
     * @param int $userId
     * @return Collection
     */
    public function getStatistics(int $clubId, int $zoneId, string $timeStart, string $timeStop, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Booking::class, $clubId]);

        return $this->repository->getStatistics($clubId, $zoneId, $timeStart, $timeStop);
    }
}
