<?php

namespace App\Repositories;

use App\Models\Control;
use Illuminate\Support\Collection;

class ControlRepository extends BaseRepository
{
    /**
     * @return Control
     */
    protected function setModel(): Control
    {
        return new Control();
    }

    /**
     * Получить контроль пользователя
     *
     * @param int $userId
     * @return Control|null
     */
    public function getByUser(int $userId): ?Control
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Обновить статус открытия смены
     *
     * @param int $userId
     * @param string $status
     * @return bool
     */
    public function updateShiftOpen(int $userId, string $status): bool
    {
        return $this->updateOrCreate($userId, ['shift_open' => $status]);
    }

    /**
     * Обновить статус закрытия смены
     *
     * @param int $userId
     * @param string $status
     * @return bool
     */
    public function updateShiftClose(int $userId, string $status): bool
    {
        return $this->updateOrCreate($userId, ['shift_close' => $status]);
    }

    /**
     * Обновить или создать запись
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateOrCreate(int $userId, array $data): bool
    {
        $control = $this->getByUser($userId);

        if ($control) {
            $control->fill($data);
            return $control->save();
        }

        return Control::create(array_merge($data, ['user_id' => $userId]))->exists;
    }
}
