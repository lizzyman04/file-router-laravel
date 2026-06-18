<?php

namespace FileRouter\Laravel;

use Illuminate\Http\Request;
use Illuminate\Routing\Router;

/**
 * Registers a file-router route table into Laravel's router.
 *
 * Routes are registered as real Laravel routes (inside a group carrying the
 * configured prefix + middleware), so they coexist with routes/web.php and
 * routes/api.php and inherit Laravel's middleware pipeline, container, and
 * route caching. Dispatch is fully deferred to Laravel; this package only
 * resolves which file handles a URL.
 */
final class RouteRegistrar
{
    public function __construct(
        private readonly Router $router,
        private readonly RouteFileDispatcher $dispatcher,
    ) {
    }

    /**
     * @param list<array{methods:string[],pattern:string,file:string}> $table
     * @param string[] $middleware
     */
    public function register(array $table, string $prefix = '', array $middleware = []): void
    {
        $this->router->group([
            'prefix' => $prefix,
            'middleware' => $middleware,
        ], function () use ($table): void {
            foreach ($table as $route) {
                $this->registerRoute($route);
            }
        });
    }

    /**
     * @param array{methods:string[],pattern:string,file:string} $route
     */
    private function registerRoute(array $route): void
    {
        [$uri, $wheres] = PatternTranslator::translate($route['pattern']);

        $file = $route['file'];
        $dispatcher = $this->dispatcher;

        $registered = $this->router->match(
            $route['methods'],
            $uri,
            static function (Request $request) use ($dispatcher, $file): mixed {
                return $dispatcher->dispatch($file, $request, $request->route()->parameters());
            }
        );

        foreach ($wheres as $param => $constraint) {
            $registered->where($param, $constraint);
        }
    }
}
