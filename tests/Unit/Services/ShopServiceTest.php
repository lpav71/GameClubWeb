<?php

namespace Tests\Unit\Services;

use App\Models\Store;
use App\Repositories\ShopRepository;
use App\Services\ShopService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ShopService $shopService;
    protected ShopRepository $shopRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shopRepository = new ShopRepository();
        $this->shopService = new ShopService($this->shopRepository);
    }

    public function test_can_create_product(): void
    {
        $data = [
            'club_id' => 1,
            'admin_id' => 1,
            'product' => 'Test Product',
            'price' => 100,
            'num' => 10,
            'types' => 1,
        ];

        $product = $this->shopService->create($data);

        $this->assertInstanceOf(Store::class, $product);
        $this->assertEquals('Test Product', $product->product);
        $this->assertEquals(100, $product->price);
    }

    public function test_can_update_product_quantity(): void
    {
        $product = Store::create([
            'club_id' => 1,
            'admin_id' => 1,
            'product' => 'Test Product',
            'price' => 100,
            'num' => 10,
        ]);

        $result = $this->shopService->addToWarehouse([
            'store_id' => $product->id,
            'club_id' => 1,
            'user_id' => 1,
            'product' => (object) ['qty' => 5, 'doc' => 'doc1', 'date' => '2024-01-01', 'provider' => 'Test'],
        ]);

        $this->assertTrue($result);
        $this->assertEquals(15, $product->fresh()->num);
    }
}
