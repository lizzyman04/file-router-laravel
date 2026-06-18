<?php
// @methods GET, PUT
return function ($request, array $params) {
    return response()->json([
        'id' => $params['id'],
        'method' => $request->method(),
    ]);
};
