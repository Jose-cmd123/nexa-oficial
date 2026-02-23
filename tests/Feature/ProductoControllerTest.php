<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_puede_listar_productos()
    {
        Producto::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->getJson('/api/v1/productos');

        $response->assertStatus(200);
    }

    public function test_puede_crear_producto()
    {
        $categoria = Categoria::factory()->create();
        $productoData = [
            'sku' => 'PRD-TEST-123',
            'nombre' => 'Producto de Prueba',
            'categoria_id' => $categoria->id,
            'precio_compra' => 100,
            'precio_venta' => 150,
            'stock_actual' => 10,
            'stock_minimo' => 5
        ];

        $response = $this->actingAs($this->admin)->postJson('/api/v1/productos', $productoData);

        $response->assertStatus(201)
            ->assertJsonFragment(['sku' => 'PRD-TEST-123']);
    }

    public function test_sku_debe_ser_unico()
    {
        $producto = Producto::factory()->create(['sku' => 'UNICO123']);
        $categoria = Categoria::factory()->create();

        $productoData = [
            'sku' => 'UNICO123',
            'nombre' => 'Otro Producto',
            'categoria_id' => $categoria->id,
            'precio_compra' => 100,
            'precio_venta' => 150,
            'stock_actual' => 10,
            'stock_minimo' => 5
        ];

        $response = $this->actingAs($this->admin)->postJson('/api/v1/productos', $productoData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sku']);
    }

    public function test_puede_buscar_por_nombre()
    {
        Producto::factory()->create(['nombre' => 'Buscame']);
        Producto::factory()->create(['nombre' => 'Otro']);

        $response = $this->actingAs($this->admin)->getJson('/api/v1/productos?search=Buscame');

        $response->assertStatus(200)
            ->assertJsonFragment(['nombre' => 'Buscame'])
            ->assertJsonMissing(['nombre' => 'Otro']);
    }

    public function test_lista_productos_stock_bajo()
    {
        Producto::factory()->create(['stock_actual' => 2, 'stock_minimo' => 5]);
        Producto::factory()->create(['stock_actual' => 10, 'stock_minimo' => 5]);

        $response = $this->actingAs($this->admin)->getJson('/api/v1/productos/stock-bajo');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }
}
