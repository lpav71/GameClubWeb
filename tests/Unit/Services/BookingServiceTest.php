<?php

namespace Tests\Unit\Services;

use App\Models\Booking;
use App\Repositories\BookingRepository;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BookingService $bookingService;
    protected BookingRepository $bookingRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bookingRepository = new BookingRepository();
        $this->bookingService = new BookingService($this->bookingRepository);
    }

    public function test_can_create_booking(): void
    {
        $data = [
            'club_id' => 1,
            'user_id' => 1,
            'id_zone' => 1,
            'price_id' => 1,
            'map_comp_id' => 1,
            'status' => 0,
        ];

        $booking = $this->bookingService->create($data);

        $this->assertInstanceOf(Booking::class, $booking);
        $this->assertEquals(1, $booking->club_id);
        $this->assertEquals(0, $booking->status);
    }

    public function test_can_cancel_booking(): void
    {
        $booking = Booking::create([
            'club_id' => 1,
            'user_id' => 1,
            'id_zone' => 1,
            'price_id' => 1,
            'map_comp_id' => 1,
            'status' => 0,
        ]);

        $result = $this->bookingService->cancelBooking($booking->id, 1);

        $this->assertTrue($result);
        $this->assertEquals(4, $booking->fresh()->status);
    }
}
