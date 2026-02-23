<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_puede_listar_clientes()
    {
        Cliente::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->getJson('/api/v1/clientes');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_puede_crear_cliente()
    {
        $clienteData = [
            'nombre_empresa' => 'Cliente Test S.A.',
            'contacto_principal' => 'Juan Perez',
            'email' => 'test@cliente.com',
            'telefono' => '1234567890',
            'estado' => 'activo'
        ];

        $response = $this->actingAs($this->admin)->postJson('/api/v1/clientes', $clienteData);

        $response->assertStatus(201)
            ->assertJsonFragment(['nombre_empresa' => 'Cliente Test S.A.']);

        $this->assertDatabaseHas('clientes', ['email' => 'test@cliente.com']);
    }

    public function test_no_puede_crear_cliente_sin_email()
    {
        $clienteData = [
            'nombre_empresa' => 'Cliente Sin Email',
            'contacto_principal' => 'Juan Perez',
        ];

        $response = $this->actingAs($this->admin)->postJson('/api/v1/clientes', $clienteData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_puede_actualizar_cliente()
    {
        $cliente = Cliente::factory()->create();

        $response = $this->actingAs($this->admin)->putJson("/api/v1/clientes/{$cliente->id}", [
            'nombre_empresa' => 'Nombre Actualizado'
        ]);

        $response->assertStatus(200);
        $this->assertEquals('Nombre Actualizado', $cliente->fresh()->nombre_empresa);
    }

    public function test_puede_eliminar_cliente()
    {
        $cliente = Cliente::factory()->create();

        $response = $this->actingAs($this->admin)->deleteJson("/api/v1/clientes/{$cliente->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
    }
}
