<?php

namespace App\Services;

use App\Repositories\DesignRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class DesignService
{
    /**
     * @var DesignRepository
     */
    protected DesignRepository $repository;

    /**
     * DesignService constructor.
     *
     * @param DesignRepository $repository
     */
    public function __construct(DesignRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить настройки дизайна
     *
     * @param int $clubId
     * @param int $userId
     * @return Model|null
     */
    public function getDesignSettings(int $clubId, int $userId): ?Model
    {
        // Gate::authorize('view', [\App\Models\ClubSetting::class, $clubId]);

        return $this->repository->getDesignSettings($clubId);
    }

    /**
     * Сохранить настройки дизайна
     *
     * @param int $clubId
     * @param array $data
     * @param int $userId
     * @return Model
     */
    public function saveDesignSettings(int $clubId, array $data, int $userId): Model
    {
        // Gate::authorize('update', [\App\Models\ClubSetting::class, $clubId]);

        return $this->repository->saveDesignSettings($clubId, $data);
    }
}
