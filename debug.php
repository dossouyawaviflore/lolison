<?php
require 'vendor/autoload.php';
 = require 'bootstrap/app.php';
 = ->make('Illuminate\Contracts\Http\Kernel');
 = Illuminate\Http\Request::create('/', 'GET');
try {
     = ->handle();
    echo ->getStatusCode();
    ->terminate(, );
} catch(Exception ) {
    echo ->getMessage();
} catch(Throwable ) {
    echo ->getMessage();
}
