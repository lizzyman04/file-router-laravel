<?php

namespace FileRouter\Laravel\Extractor;

use FileRouter\MethodExtractor;

/**
 * Reads HTTP methods from a `@methods` header comment in a route file.
 *
 *     <?php
 *     // @methods GET, PUT
 *     return fn ($request, $params) => response()->json(...);
 *
 * `@methods *` (or no `@methods` line at all) ... defaults to GET only.
 * This keeps route files plain PHP callables with no framework coupling —
 * the method list is read from text, the file is never executed during scan.
 */
final class CommentMethodExtractor implements MethodExtractor
{
    private const ANY_METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'];

    public function extract(string $file): array
    {
        $content = @\file_get_contents($file);
        if ($content === false) {
            return ['GET'];
        }

        if (!\preg_match('/@methods\s+([^\r\n]+)/i', $content, $m)) {
            return ['GET'];
        }

        $raw = \trim($m[1]);
        if ($raw === '*' || \strtoupper($raw) === 'ANY') {
            return self::ANY_METHODS;
        }

        $methods = \preg_split('/[\s,]+/', \strtoupper($raw), -1, PREG_SPLIT_NO_EMPTY);
        $methods = \array_values(\array_unique($methods ?: []));

        return $methods === [] ? ['GET'] : $methods;
    }
}
