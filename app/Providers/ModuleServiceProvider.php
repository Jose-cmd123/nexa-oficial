<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
    //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $modules = [
            'Clientes',
            'Inventario',
            'Ventas',
            'Compras',
            'Dashboard',
            'Common'
        ];

        foreach ($modules as $module) {
            $routePath = app_path("Modules/{$module}/routes.php");
            if (file_exists($routePath)) {
                $this->loadRoutesFrom($routePath);
            }
        }
    }
}
