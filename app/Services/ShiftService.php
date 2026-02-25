<?php

namespace App\Services;

use App\Models\Club;
use App\Models\Control;
use App\Models\Finance;
use App\Repositories\ControlRepository;
use App\Repositories\FinanceRepository;
use Carbon\Carbon;

class ShiftService
{
    /**
     * @var FinanceRepository
     */
    protected FinanceRepository $financeRepository;

    /**
     * @var ControlRepository
     */
    protected ControlRepository $controlRepository;

    /**
     * ShiftService constructor.
     *
     * @param FinanceRepository $financeRepository
     * @param ControlRepository $controlRepository
     */
    public function __construct(
        FinanceRepository $financeRepository,
        ControlRepository $controlRepository
    ) {
        $this->financeRepository = $financeRepository;
        $this->controlRepository = $controlRepository;
    }

    /**
     * Открыть смену
     *
     * @param array $data
     * @return Finance|null
     * @throws \Exception
     */
    public function openShift(array $data): ?Finance
    {
        // Проверяем клуб по API-ключу
        $club = Club::where('api_key', $data['apikey'])->first();

        if (!$club) {
            return null;
        }

        $timeZone = (int) $club->time_zone;
        $openTime = Carbon::now()->addMinutes($timeZone + 180);

        $shiftData = [
            'admin_id' => $data['admin_id'],
            'admin_name' => $data['admin_name'],
            'club_id' => $club->id,
            'shift' => $data['shift'],
            'cash_box_serial' => $data['cash_box_serial'] ?? null,
            'status' => true,
            'open_shift' => $openTime,
        ];

        $finance = $this->financeRepository->openShift($shiftData);

        // Обновляем контроль смены
        $this->updateShiftControl($data['admin_id'], 'shift_open', true);

        return $finance;
    }

    /**
     * Закрыть смену
     *
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function closeShift(array $data): bool
    {
        $club = Club::where('api_key', $data['apikey'])->first();

        if (!$club) {
            return false;
        }

        $finance = $this->financeRepository->getOpenShift($club->id);

        if (!$finance || $finance->shift !== $data['shift'] || $finance->admin_id !== $data['admin_id']) {
            return false;
        }

        $timeZone = $club->time_zone;
        $closeTime = Carbon::now()->addHours(3)->addMinutes($timeZone);

        $result = $this->financeRepository->closeShift($finance, [
            'close_shift' => $closeTime,
        ]);

        if ($result) {
            $this->updateShiftControl($data['admin_id'], 'shift_close', true);
        }

        return $result;
    }

    /**
     * Установить флаг открытия модального окна смены
     *
     * @param int $adminId
     * @return bool
     */
    public function setOpenModalFlag(int $adminId): bool
    {
        return $this->updateShiftControl($adminId, 'shift_open', true);
    }

    /**
     * Установить флаг закрытия модального окна смены
     *
     * @param int $adminId
     * @return bool
     */
    public function setCloseModalFlag(int $adminId): bool
    {
        return $this->updateShiftControl($adminId, 'shift_close', true);
    }

    /**
     * Обновить контроль смены
     *
     * @param int $adminId
     * @param string $field
     * @param bool $value
     * @return bool
     */
    protected function updateShiftControl(int $adminId, string $field, bool $value): bool
    {
        return $this->controlRepository->updateOrCreate($adminId, [
            $field => $value ? 'open' : 'closed',
        ]);
    }
}
