<?php

namespace App\Services;

use App\Enums\ShiftStatus;
use App\Models\Club;
use App\Models\Control;
use App\Models\Finance;
use App\Repositories\FinanceRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FinanceService extends BaseService
{
    /**
     * @var FinanceRepository
     */
    protected FinanceRepository $repository;

    /**
     * FinanceService constructor.
     *
     * @param FinanceRepository $repository
     */
    public function __construct(FinanceRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritDoc}
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * {@inheritDoc}
     */
    public function find(int $id): ?Finance
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Finance
    {
        return $this->repository->create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Получить данные о смене для клуба
     *
     * @param int $clubId
     * @return array
     */
    public function getShiftData(int $clubId): array
    {
        $openShift = $this->repository->getOpenShift($clubId);

        if ($openShift) {
            return [
                'shift' => ShiftStatus::OPEN->value,
                'finance' => collect([
                    [
                        'cash' => $openShift->cash,
                        'nocash' => $openShift->nocash,
                        'shop_cash' => $openShift->shop_cash,
                        'shop_nocash' => $openShift->shop_nocash,
                        'time' => $openShift->open_shift?->format('d.m.Y H:i'),
                    ]
                ])
            ];
        }

        $closedShift = $this->repository->getLastClosedShift($clubId);

        return [
            'shift' => ShiftStatus::CLOSED->value,
            'finance' => $closedShift ? collect([
                [
                    'cash' => $closedShift->cash,
                    'nocash' => $closedShift->nocash,
                    'shop_cash' => $closedShift->shop_cash,
                    'shop_nocash' => $closedShift->shop_nocash,
                    'time' => $closedShift->close_shift?->format('d.m.Y H:i'),
                ]
            ]) : collect(),
        ];
    }

    /**
     * Проверить статус смены
     *
     * @param int $clubId
     * @return array
     */
    public function checkShiftStatus(int $clubId): array
    {
        $hasOpenShift = $this->repository->hasOpenShift($clubId);

        return [
            'shiftStatus' => $hasOpenShift ? ShiftStatus::OPEN->value : ShiftStatus::CLOSED->value,
        ];
    }

    /**
     * Получить все финансы клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getAllFinance(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Finance::class, $clubId]);

        $financeData = $this->repository->getAllWithAdminData($clubId);

        return $financeData->map(function ($item) {
            $item->status = $item->status ? ShiftStatus::OPEN->label() : ShiftStatus::CLOSED->label();
            return $item;
        });
    }

    /**
     * Фильтровать финансы
     *
     * @param int $clubId
     * @param array $filters
     * @return Collection
     */
    public function filterFinance(int $clubId, array $filters): Collection
    {
        // Gate::authorize('viewAny', [Finance::class, $clubId]);

        $financeData = $this->repository->filter($clubId, $filters);

        return $financeData->map(function ($item) {
            $item->status = $item->status ? ShiftStatus::OPEN->label() : ShiftStatus::CLOSED->label();
            return $item;
        });
    }

    /**
     * Открыть смену
     *
     * @param array $data
     * @return Finance
     * @throws \Exception
     */
    public function openShift(array $data): Finance
    {
        // Gate::authorize('openShift', [Finance::class, $data['club_id']]);

        // Проверяем клуб по API-ключу
        $club = Club::where('api_key', $data['apikey'])->firstOrFail();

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

        $finance = $this->repository->openShift($shiftData);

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
        $club = Club::where('api_key', $data['apikey'])->firstOrFail();

        $finance = $this->repository->getOpenShift($club->id);

        if (!$finance || $finance->shift !== $data['shift'] || $finance->admin_id !== $data['admin_id']) {
            return false;
        }

        // Gate::authorize('closeShift', $finance);

        $closeTime = Carbon::now()->addHours(3)->addMinutes($club->time_zone);

        $result = $this->repository->closeShift($finance, [
            'close_shift' => $closeTime,
        ]);

        if ($result) {
            $this->updateShiftControl($data['admin_id'], 'shift_close', true);
        }

        return $result;
    }

    /**
     * Обновить контроль смены
     *
     * @param int $adminId
     * @param string $field
     * @param bool $value
     * @return void
     */
    protected function updateShiftControl(int $adminId, string $field, bool $value): void
    {
        $control = Control::where('user_id', $adminId)->first();

        if ($control) {
            $control->$field = $value ? 'open' : 'closed';
            $control->save();
        } else {
            Control::create([
                'user_id' => $adminId,
                $field => $value ? 'open' : 'closed',
            ]);
        }
    }

    /**
     * Получить данные для диаграммы
     *
     * @param int $clubId
     * @return array
     */
    public function getDiagramData(int $clubId): array
    {
        return $this->repository->getTotals($clubId);
    }

    /**
     * Получить администраторов клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAdmins(int $clubId): Collection
    {
        return DB::table('users')
            ->select('id', 'name')
            ->where('club_id', $clubId)
            ->get();
    }

    /**
     * Получить клиентов клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getClients(int $clubId): Collection
    {
        return DB::table('clients')
            ->select('id', 'login')
            ->where('club_id', $clubId)
            ->get();
    }

    /**
     * Проверить возможность открытия смены
     *
     * @param int $clubId
     * @return string
     */
    public function verifyOpenShift(int $clubId): string
    {
        $hasOpenShift = $this->repository->hasOpenShift($clubId);
        return $hasOpenShift ? 'Смена уже открыта' : 'Можно открыть смену';
    }

    /**
     * Проверить возможность закрытия смены
     *
     * @param int $clubId
     * @return string
     */
    public function verifyCloseShift(int $clubId): string
    {
        $hasOpenShift = $this->repository->hasOpenShift($clubId);
        return $hasOpenShift ? 'Можно закрыть смену' : 'Смена не открыта';
    }
}
