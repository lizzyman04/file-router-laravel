<?php

namespace FileRouter\Laravel;

use Illuminate\Http\Request;
use RuntimeException;

/**
 * Invokes a file-based route file.
 *
 * A route file returns a callable handler:
 *
 *     <?php
 *     // @methods GET, PUT
 *     return function (\Illuminate\Http\Request $request, array $params) {
 *         return response()->json(['id' => $params['id']]);
 *     };
 *
 * The returned callable is required once and cached. Whatever it returns is
 * handed back to Laravel, which converts it to a Response (arrays become JSON,
 * strings become HTML, Responsable/Response pass through, etc).
 */
final class RouteFileDispatcher
{
    /** @var array<string,callable> */
    private array $handlers = [];

    /**
     * @param array<string,mixed> $params
     */
    public function dispatch(string $file, Request $request, array $params): mixed
    {
        $handler = $this->load($file);

        return $handler($request, $params);
    }

    private function load(string $file): callable
    {
        if (isset($this->handlers[$file])) {
            return $this->handlers[$file];
        }

        $handler = (static function (string $__file) {
            return require $__file;
        })($file);

        if (!\is_callable($handler)) {
            throw new RuntimeException(
                "Route file [{$file}] must return a callable handler."
            );
        }

        return $this->handlers[$file] = $handler;
    }
}
