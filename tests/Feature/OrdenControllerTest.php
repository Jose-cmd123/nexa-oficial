<?php

namespace Tests\Feature;

use App\Models\Orden;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrdenControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $vendedor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->vendedor = User::factory()->create(['role' => 'vendedor']);
    }

    public function test_puede_crear_orden()
    {
        $cliente = Cliente::factory()->create();
        $producto = Producto::factory()->create(['stock_actual' => 10, 'precio_venta' => 100]);

        $ordenData = [
            'cliente_id' => $cliente->id,
            'user_id' => $this->vendedor->id,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 2,
                    'descuento' => 0
                ]
            ]
        ];

        $response = $this->actingAs($this->vendedor)->postJson('/api/v1/ventas/ordenes', $ordenData);

        $response->assertSuccessful();
        $this->assertDatabaseHas('ordenes', ['cliente_id' => $cliente->id]);
    }

    public function test_calcula_totales_correctamente()
    {
        $cliente = Cliente::factory()->create();
        $producto = Producto::factory()->create(['stock_actual' => 10, 'precio_venta' => 100]);

        $ordenData = [
            'cliente_id' => $cliente->id,
            'user_id' => $this->vendedor->id,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 1,
                    'descuento' => 0
                ]
            ]
        ];

        $response = $this->actingAs($this->vendedor)->postJson('/api/v1/ventas/ordenes', $ordenData);

        // Subtotal: 100, IVA (16%): 16, Total: 116
        $response->assertJsonPath('data.subtotal', '100.00')
            ->assertJsonPath('data.impuestos', '16.00')
            ->assertJsonPath('data.total', '116.00');
    }

    public function test_descuenta_stock_al_entregar()
    {
        $cliente = Cliente::factory()->create();
        $producto = Producto::factory()->create(['stock_actual' => 10, 'precio_venta' => 100]);

        $ordenData = [
            'cliente_id' => $cliente->id,
            'user_id' => $this->vendedor->id,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 3,
                    'descuento' => 0
                ]
            ]
        ];

        $response = $this->actingAs($this->vendedor)->postJson('/api/v1/ventas/ordenes', $ordenData);
        $ordenId = $response->json('data.id');

        // Cambiar estado a 'enviada'
        $this->actingAs($this->vendedor)->patchJson("/api/v1/ventas/ordenes/{$ordenId}/estado", ['estado' => 'enviada']);

        $this->assertEquals(7, $producto->fresh()->stock_actual);
    }

    public function test_no_puede_modificar_orden_entregada()
    {
        $orden = Orden::factory()->create(['estado' => 'enviada']);

        $response = $this->actingAs($this->vendedor)->putJson("/api/v1/ventas/ordenes/{$orden->id}", [
            'estado' => 'cancelada'
        ]);

        $response->assertStatus(400);
    }
}
