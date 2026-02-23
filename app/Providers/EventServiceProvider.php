<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Events\OrdenCreada;
use App\Listeners\ActualizarStockOrden;

use App\Events\OrdenEntregada;
use App\Listeners\DescontarStockFinal;

use App\Events\CompraRecibida;
use App\Listeners\IncrementarStock;

use App\Events\StockBajo;
use App\Listeners\NotificarAdministrador;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        OrdenEntregada::class => [
            DescontarStockFinal::class ,
        ],
        CompraRecibida::class => [
            IncrementarStock::class ,
        ],
        StockBajo::class => [
            NotificarAdministrador::class ,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
