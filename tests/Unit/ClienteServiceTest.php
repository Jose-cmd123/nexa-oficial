<?php

namespace Tests\Unit;

use App\Modules\Clientes\Services\ClienteService;
use App\Modules\Clientes\Repositories\ClienteRepositoryInterface;
use Mockery;
use Tests\TestCase;

class ClienteServiceTest extends TestCase
{
    protected $repository;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(ClienteRepositoryInterface::class);
        $this->service = new ClienteService($this->repository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_crear_cliente_llama_al_repositorio()
    {
        $data = ['nombre' => 'Test'];
        $this->repository->shouldReceive('create')->once()->with($data)->andReturn((object)$data);

        $result = $this->service->crearCliente($data);

        $this->assertEquals('Test', $result->nombre);
    }

    public function test_listar_clientes_llama_all_cuando_no_hay_filtros()
    {
        $this->repository->shouldReceive('all')->once()->andReturn(collect([]));

        $result = $this->service->listarClientes();
        $this->assertCount(0, $result);
    }
}
