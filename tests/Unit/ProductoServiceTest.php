<?php

namespace Tests\Unit;

use App\Modules\Inventario\Services\ProductoService;
use App\Modules\Inventario\Repositories\ProductoRepositoryInterface;
use Mockery;
use Tests\TestCase;

class ProductoServiceTest extends TestCase
{
    protected $repository;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(ProductoRepositoryInterface::class);
        $this->service = new ProductoService($this->repository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_verificar_stock_bajo_funciona()
    {
        $producto = (object)['id' => 1, 'stock_actual' => 2, 'stock_minimo' => 5];

        $this->repository->shouldReceive('find')->with(1)->andReturn($producto);

        $result = $this->service->estaBajoStock(1);

        $this->assertTrue($result);
    }
}
