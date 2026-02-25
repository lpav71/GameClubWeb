<?php

namespace App\Repositories;

use App\Models\ClubSetting;
use Illuminate\Database\Eloquent\Model;

class DesignRepository
{
    /**
     * Получить настройки дизайна клуба
     *
     * @param int $clubId
     * @return Model|null
     */
    public function getDesignSettings(int $clubId): ?Model
    {
        return ClubSetting::where('club_id', $clubId)->first();
    }

    /**
     * Сохранить настройки дизайна
     *
     * @param int $clubId
     * @param array $data
     * @return Model
     */
    public function saveDesignSettings(int $clubId, array $data): Model
    {
        $settings = ClubSetting::where('club_id', $clubId)->first();

        if (!$settings) {
            $data['club_id'] = $clubId;
            return ClubSetting::create($data);
        }

        $settings->update($data);
        return $settings->fresh();
    }
}
