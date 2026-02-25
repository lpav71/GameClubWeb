<?php

namespace Tests\Unit\Services;

use App\Models\Club;
use App\Models\Finance;
use App\Repositories\FinanceRepository;
use App\Repositories\ControlRepository;
use App\Services\ShiftService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ShiftService $shiftService;
    protected FinanceRepository $financeRepository;
    protected ControlRepository $controlRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->financeRepository = new FinanceRepository();
        $this->controlRepository = new ControlRepository();
        $this->shiftService = new ShiftService($this->financeRepository, $this->controlRepository);
    }

    public function test_can_open_shift(): void
    {
        $club = Club::create([
            'name' => 'Test Club',
            'api_key' => 'test-api-key',
            'time_zone' => 0,
        ]);

        $data = [
            'admin_id' => 1,
            'admin_name' => 'Test Admin',
            'shift' => 'Day',
            'cash_box_serial' => '12345',
            'apikey' => 'test-api-key',
        ];

        $finance = $this->shiftService->openShift($data);

        $this->assertInstanceOf(Finance::class, $finance);
        $this->assertTrue($finance->status);
    }

    public function test_can_close_shift(): void
    {
        $club = Club::create([
            'name' => 'Test Club',
            'api_key' => 'test-api-key',
            'time_zone' => 0,
        ]);

        // Сначала открываем смену
        $openData = [
            'admin_id' => 1,
            'admin_name' => 'Test Admin',
            'shift' => 'Day',
            'apikey' => 'test-api-key',
        ];
        $this->shiftService->openShift($openData);

        // Теперь закрываем
        $closeData = [
            'admin_id' => 1,
            'shift' => 'Day',
            'apikey' => 'test-api-key',
        ];

        $result = $this->shiftService->closeShift($closeData);

        $this->assertTrue($result);
    }

    public function test_set_modal_flags(): void
    {
        $result = $this->shiftService->setOpenModalFlag(1);
        $this->assertTrue($result);

        $result = $this->shiftService->setCloseModalFlag(1);
        $this->assertTrue($result);
    }
}
