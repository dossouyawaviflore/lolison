<?php
define('LARAVEL_START', microtime(true));
require 'vendor/autoload.php';
 = require_once 'bootstrap/app.php';
 = ->make('Illuminate\Contracts\Http\Kernel');
 = Illuminate\Http\Request::capture();
try {
     = ->handle();
    echo ->getStatusCode();
    ->terminate(, );
} catch (Throwable ) {
    echo ->getMessage();
}
