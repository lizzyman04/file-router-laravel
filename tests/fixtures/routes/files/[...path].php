<?php
// @methods GET
return fn ($request, array $params) => response()->json(['path' => $params['path']]);
