<?php

namespace App\Services;

use App\Repositories\DashboardRepository;

class DashboardService
{
    /**
     * @var DashboardRepository
     */
    protected DashboardRepository $repository;

    /**
     * DashboardService constructor.
     *
     * @param DashboardRepository $repository
     */
    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить статистику для дашборда
     *
     * @param int $adminId
     * @return array
     */
    public function getStatistics(int $adminId): array
    {
        return $this->repository->getStatistics($adminId);
    }
}
