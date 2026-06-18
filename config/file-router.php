<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Routes directory
    |--------------------------------------------------------------------------
    | Directory scanned for file-based route files. The directory structure
    | becomes the route table (Next.js style): users/[id].php -> /users/{id}.
    | Set to null to disable registration.
    */
    'routes_path' => base_path('routes/pages'),

    /*
    |--------------------------------------------------------------------------
    | URL prefix
    |--------------------------------------------------------------------------
    | Prepended to every file-based route, e.g. 'api' serves them under /api/*.
    */
    'prefix' => '',

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    | Middleware group(s) applied to all file-based routes. Use 'web' for
    | session/CSRF, 'api' for stateless, or your own custom middleware.
    */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Compiled-route cache directory
    |--------------------------------------------------------------------------
    | Where the compiled route table is cached. null disables caching (the
    | directory is rescanned each boot). A good production value is
    | storage_path('framework/cache/file-router').
    */
    'cache_dir' => null,
];
