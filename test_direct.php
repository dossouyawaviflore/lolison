<?php
require 'vendor/autoload.php';
\ = require 'bootstrap/app.php';
\ = \->make(Illuminate\Contracts\Http\Kernel::class);
\ = Illuminate\Http\Request::create('/', 'GET');
try {
    \ = \->handle(\);
    echo \->getStatusCode().PHP_EOL;
    if(\->getStatusCode()==500) { 
        \ = \->getContent();
        echo substr(\,0,300).PHP_EOL; 
    }
    \->terminate(\, \);
} catch(Exception \) {
    echo 'ERR: '.\->getMessage().PHP_EOL;
}
