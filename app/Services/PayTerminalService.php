<?php

namespace App\Services;

use App\Models\CashboxSetting;
use App\Repositories\PayTerminalRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class PayTerminalService
{
    /**
     * @var PayTerminalRepository
     */
    protected PayTerminalRepository $repository;

    /**
     * PayTerminalService constructor.
     *
     * @param PayTerminalRepository $repository
     */
    public function __construct(PayTerminalRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить типы касс
     *
     * @return Collection
     */
    public function getCashboxTypes(): Collection
    {
        return $this->repository->getCashboxTypes();
    }

    /**
     * Получить типы подключения
     *
     * @return Collection
     */
    public function getCashboxConnectTypes(): Collection
    {
        return $this->repository->getCashboxConnectTypes();
    }

    /**
     * Сохранить настройки кассы
     *
     * @param array $data
     * @param int $clubId
     * @return CashboxSetting
     */
    public function saveSettings(array $data, int $clubId): CashboxSetting
    {
        // Gate::authorize('manage', [CashboxSetting::class, $clubId]);

        $data['club_id'] = $clubId;

        return $this->repository->saveSettings($data);
    }

    /**
     * Получить настройки кассы
     *
     * @param int $clubId
     * @param int $userId
     * @return CashboxSetting|null
     */
    public function getSettings(int $clubId, int $userId): ?CashboxSetting
    {
        // Gate::authorize('view', [CashboxSetting::class, $clubId]);

        return $this->repository->getSettings($clubId);
    }
}
