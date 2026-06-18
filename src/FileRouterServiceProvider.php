<?php

namespace FileRouter\Laravel;

use FileRouter\FileRouter;
use FileRouter\Laravel\Extractor\CommentMethodExtractor;
use Illuminate\Support\ServiceProvider;

/**
 * Registers file-based routes into a Laravel application.
 *
 * Publish the config, drop route files into the configured directory, and they
 * are registered as native Laravel routes on boot — coexisting with
 * routes/web.php and routes/api.php.
 */
final class FileRouterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/file-router.php', 'file-router');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/file-router.php' => $this->app->configPath('file-router.php'),
        ], 'file-router-config');

        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        $config = $this->app['config']->get('file-router', []);
        $path = $config['routes_path'] ?? null;

        if (!\is_string($path) || !\is_dir($path)) {
            return;
        }

        $fileRouter = new FileRouter($path, [
            'methodExtractor' => new CommentMethodExtractor(),
            'cacheDir' => $config['cache_dir'] ?? null,
        ]);

        $registrar = new RouteRegistrar($this->app['router'], new RouteFileDispatcher());

        $registrar->register(
            $fileRouter->routeTable(),
            (string) ($config['prefix'] ?? ''),
            (array) ($config['middleware'] ?? [])
        );
    }
}
