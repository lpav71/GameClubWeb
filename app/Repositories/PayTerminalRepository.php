<?php

namespace App\Repositories;

use App\Models\CashboxConnectType;
use App\Models\CashboxSetting;
use App\Models\CashboxType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PayTerminalRepository extends BaseRepository
{
    /**
     * @return CashboxSetting
     */
    protected function setModel(): CashboxSetting
    {
        return new CashboxSetting();
    }

    /**
     * Получить типы касс
     *
     * @return Collection
     */
    public function getCashboxTypes(): Collection
    {
        return CashboxType::all();
    }

    /**
     * Получить типы подключения
     *
     * @return Collection
     */
    public function getCashboxConnectTypes(): Collection
    {
        return CashboxConnectType::all();
    }

    /**
     * Сохранить настройки кассы
     *
     * @param array $data
     * @return CashboxSetting
     */
    public function saveSettings(array $data): CashboxSetting
    {
        $setting = $this->model->newQuery()
            ->where('club_id', $data['club_id'])
            ->first();

        if (!$setting) {
            return $this->model->newQuery()->create($data);
        }

        $setting->update($data);
        return $setting->fresh();
    }

    /**
     * Получить настройки кассы клуба
     *
     * @param int $clubId
     * @return CashboxSetting|null
     */
    public function getSettings(int $clubId): ?CashboxSetting
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->first();
    }
}
