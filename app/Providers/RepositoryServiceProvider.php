<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Clientes
use App\Modules\Clientes\Repositories\ClienteRepositoryInterface;
use App\Modules\Clientes\Repositories\ClienteRepository;

// Inventario
use App\Modules\Inventario\Repositories\ProductoRepositoryInterface;
use App\Modules\Inventario\Repositories\ProductoRepository;
use App\Modules\Inventario\Repositories\CategoriaRepositoryInterface;
use App\Modules\Inventario\Repositories\CategoriaRepository;

// Ventas
use App\Modules\Ventas\Repositories\OrdenRepositoryInterface;
use App\Modules\Ventas\Repositories\OrdenRepository;
use App\Modules\Ventas\Repositories\DetalleOrdenRepositoryInterface;
use App\Modules\Ventas\Repositories\DetalleOrdenRepository;

// Compras
use App\Modules\Compras\Repositories\CompraRepositoryInterface;
use App\Modules\Compras\Repositories\CompraRepository;
use App\Modules\Compras\Repositories\ProveedorRepositoryInterface;
use App\Modules\Compras\Repositories\ProveedorRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Clientes
        $this->app->bind(ClienteRepositoryInterface::class , ClienteRepository::class);

        // Inventario
        $this->app->bind(ProductoRepositoryInterface::class , ProductoRepository::class);
        $this->app->bind(CategoriaRepositoryInterface::class , CategoriaRepository::class);

        // Ventas
        $this->app->bind(OrdenRepositoryInterface::class , OrdenRepository::class);
        $this->app->bind(DetalleOrdenRepositoryInterface::class , DetalleOrdenRepository::class);

        // Compras
        $this->app->bind(CompraRepositoryInterface::class , CompraRepository::class);
        $this->app->bind(ProveedorRepositoryInterface::class , ProveedorRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    //
    }
}
