<?php

namespace App\Services;

use App\Models\Booking;
use App\Repositories\BookingRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class BookingService extends BaseService
{
    /**
     * @var BookingRepository
     */
    protected BookingRepository $repository;

    /**
     * BookingService constructor.
     *
     * @param BookingRepository $repository
     */
    public function __construct(BookingRepository $repository)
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
    public function find(int $id): ?Booking
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Booking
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
     * Получить все бронирования клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getAllForClub(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Booking::class, $clubId]);

        return $this->repository->getAllForClub($clubId);
    }

    /**
     * Отменить бронирование
     *
     * @param int $id
     * @param int $clubId
     * @return bool
     */
    public function cancelBooking(int $id, int $clubId): bool
    {
        $booking = $this->repository->find($id);

        if (!$booking || $booking->club_id !== $clubId) {
            return false;
        }

        // Gate::authorize('cancel', $booking);

        return $this->repository->cancel($id);
    }

    /**
     * Получить занятые компьютеры
     *
     * @param Carbon $timeStart
     * @param Carbon $timeStop
     * @param int $clubId
     * @return Collection
     */
    public function getBusyMaps(Carbon $timeStart, Carbon $timeStop, int $clubId): Collection
    {
        return $this->repository->getBusyMaps($timeStart, $timeStop, $clubId);
    }

    /**
     * Получить статистику по тарифам
     *
     * @param int $clubId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     * @return Collection
     */
    public function getTariffStatistics(int $clubId, ?string $dateFrom = null, ?string $dateTo = null): Collection
    {
        return $this->repository->getTariffStatistics($clubId, $dateFrom, $dateTo);
    }

    /**
     * Получить количество бронирований по времени
     *
     * @param Carbon $now
     * @param int $clubId
     * @return int
     */
    public function getCountPerHour(Carbon $now, int $clubId): int
    {
        return $this->repository->getCountPerHour($now, $clubId);
    }
}
