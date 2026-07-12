<?php

use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::create(
    '/api/get_hazard_details',
    'GET',
    $_GET,
    $_COOKIE,
    $_FILES,
    $_SERVER,
));
