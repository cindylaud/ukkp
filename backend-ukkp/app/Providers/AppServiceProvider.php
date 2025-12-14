<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void
    {
        // Load helper for kitab name mapping
        $helperPath = app_path('Helpers/KitabHelper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }

        // Ensure middleware aliases are always registered (web + api)
        $router->aliasMiddleware('roles', \App\Http\Middleware\CheckRole::class);
        // Backward-compat alias in case some routes still use 'role:'
        $router->aliasMiddleware('role', \App\Http\Middleware\CheckRole::class);

        // Register console commands if running in CLI
        if ($this->app->runningInConsole()) {
            $this->commands([
                \App\Console\Commands\VertexModelsList::class,
            ]);
        }
    }
}
