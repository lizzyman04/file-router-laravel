<?php

namespace FileRouter\Laravel;

/**
 * Translates a file-router URL pattern into Laravel's route syntax.
 *
 *   /                  -> ['/',            []]
 *   /users/{id}        -> ['users/{id}',   []]
 *   /files/{slug:*}    -> ['files/{slug}', ['slug' => '.*']]   (catch-all)
 *
 * Dynamic segments (`{id}`) map straight across; catch-all segments
 * (`{slug:*}`) become a normal Laravel parameter constrained to `.*` so it
 * captures the remaining path.
 */
final class PatternTranslator
{
    /**
     * @return array{0:string,1:array<string,string>} [uri, where-constraints]
     */
    public static function translate(string $pattern): array
    {
        if ($pattern === '/') {
            return ['/', []];
        }

        $wheres = [];
        $uri = \preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*):\*\}/',
            static function (array $m) use (&$wheres): string {
                $wheres[$m[1]] = '.*';
                return '{' . $m[1] . '}';
            },
            $pattern
        );

        return [\ltrim($uri, '/'), $wheres];
    }
}
