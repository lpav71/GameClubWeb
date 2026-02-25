<?php

namespace Tests\Unit\Services;

use App\Models\Finance;
use App\Repositories\FinanceRepository;
use App\Services\FinanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected FinanceService $financeService;
    protected FinanceRepository $financeRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->financeRepository = new FinanceRepository();
        $this->financeService = new FinanceService($this->financeRepository);
    }

    public function test_can_create_finance_record(): void
    {
        $data = [
            'admin_id' => 1,
            'admin_name' => 'Test Admin',
            'club_id' => 1,
            'shift' => 'Day',
            'status' => true,
            'cash' => 1000,
            'nocash' => 500,
        ];

        $finance = $this->financeService->create($data);

        $this->assertInstanceOf(Finance::class, $finance);
        $this->assertEquals(1, $finance->admin_id);
        $this->assertEquals(1000, $finance->cash);
    }

    public function test_can_check_shift_status(): void
    {
        $clubId = 1;

        $result = $this->financeService->checkShiftStatus($clubId);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('shiftStatus', $result);
    }

    public function test_open_shift_returns_correct_data(): void
    {
        // Создаём тестовый клуб
        $club = \App\Models\Club::create([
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
            'club_id' => $club->id,
        ];

        $finance = $this->financeService->openShift($data);

        $this->assertInstanceOf(Finance::class, $finance);
        $this->assertTrue($finance->status);
        $this->assertNotNull($finance->open_shift);
    }
}
