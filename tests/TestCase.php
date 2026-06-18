<?php

namespace FileRouter\Laravel\Tests;

use FileRouter\Laravel\FileRouterServiceProvider;
use Illuminate\Routing\Router;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [FileRouterServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('file-router.routes_path', __DIR__ . '/fixtures/routes');
        $app['config']->set('file-router.prefix', '');
        // A custom middleware (instead of 'web') so we both avoid CSRF in tests
        // and verify configured middleware reaches the file-based routes.
        $app['config']->set('file-router.middleware', [HeaderMiddleware::class]);
    }

    /**
     * A native Laravel route, to prove file-based routes coexist with
     * routes/web.php-style routes without conflict.
     */
    protected function defineRoutes($router): void
    {
        /** @var Router $router */
        $router->get('/native', fn () => response()->json(['route' => 'native']));
    }
}
