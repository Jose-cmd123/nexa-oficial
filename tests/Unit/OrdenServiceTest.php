<?php

namespace Tests\Unit;

use App\Modules\Ventas\Services\OrdenService;
use App\Modules\Ventas\Repositories\OrdenRepositoryInterface;
use App\Modules\Ventas\Repositories\DetalleOrdenRepositoryInterface;
use App\Modules\Inventario\Repositories\ProductoRepositoryInterface;
use Mockery;
use Tests\TestCase;

class OrdenServiceTest extends TestCase
{
    protected $ordenRepo;
    protected $detalleRepo;
    protected $prodRepo;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ordenRepo = Mockery::mock(OrdenRepositoryInterface::class);
        $this->detalleRepo = Mockery::mock(DetalleOrdenRepositoryInterface::class);
        $this->prodRepo = Mockery::mock(ProductoRepositoryInterface::class);

        $this->service = new OrdenService($this->ordenRepo, $this->detalleRepo, $this->prodRepo);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_calcular_totales_con_iva()
    {
        $producto = (object)['id' => 1, 'precio_venta' => 100];
        $this->prodRepo->shouldReceive('find')->with(1)->andReturn($producto);

        $productosData = [
            ['producto_id' => 1, 'cantidad' => 2, 'descuento' => 10]
        ];

        // Total sin descuento: 200, Con descuento: 190. 
        // Subtotal: 190, IVA (16%): 30.4, Total: 220.4

        $result = $this->service->calcularTotales($productosData);

        $this->assertEquals(190, $result['subtotal']);
        $this->assertEquals(30.4, round($result['impuestos'], 2));
        $this->assertEquals(220.4, round($result['total'], 2));
    }

    public function test_generar_numero_orden_formato()
    {
        $numero = $this->service->generarNumeroOrden();

        $prefix = config('crm.numero_orden_prefix', 'ORD-');
        $this->assertStringStartsWith($prefix, $numero);
    }
}
