<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * @var BookingService
     */
    protected BookingService $bookingService;

    /**
     * BookingController constructor.
     *
     * @param BookingService $bookingService
     */
    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Получить все бронирования
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllClients(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $bookings = $this->bookingService->getAllForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        return response()->json($bookings);
    }

    /**
     * Отменить бронирование
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function cancelBooking(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:booking,id',
            'club_id' => 'required|integer|exists:club,id',
        ]);

        $result = $this->bookingService->cancelBooking(
            $request->id,
            $request->club_id
        );

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Получить все бронирования за день
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllBookingsPerDay(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'date' => 'nullable|date',
        ]);

        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
        $timeStart = $date->copy()->startOfDay();
        $timeStop = $date->copy()->endOfDay();

        $bookings = $this->bookingService->getBusyMaps($timeStart, $timeStop, $request->club_id);

        return response()->json($bookings);
    }

    /**
     * Получить все бронирования за день (API)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllBookingsPerDayAPI(Request $request): JsonResponse
    {
        return $this->getAllBookingsPerDay($request);
    }

    /**
     * Получить доступные часы для бронирования
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllBookingsHours(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'date' => 'nullable|date',
        ]);

        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
        $hours = [];

        for ($i = 0; $i < 24; $i++) {
            $timeStart = $date->copy()->setHour($i)->startOfHour();
            $count = $this->bookingService->getCountPerHour($timeStart, $request->club_id);
            $hours[] = [
                'hour' => $i,
                'bookings_count' => $count,
            ];
        }

        return response()->json($hours);
    }

    /**
     * Получить резервирования
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function reservations(Request $request): JsonResponse
    {
        // TODO: Реализовать метод
        return response()->json([]);
    }

    /**
     * Получить баланс пользователя
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function userCash(Request $request): JsonResponse
    {
        // TODO: Реализовать метод
        return response()->json(['balance' => 0]);
    }

    /**
     * Получить статистику бронирований
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function draw(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $statistics = $this->bookingService->getTariffStatistics(
            $request->club_id,
            $request->date_from,
            $request->date_to
        );

        return response()->json($statistics);
    }
}
