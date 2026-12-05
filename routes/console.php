<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Rutas de consola
|--------------------------------------------------------------------------
|
| Este archivo es donde puedes definir todos los comandos de consola
| basados en Closure. Cada Closure se vincula a una instancia de comando,
| lo que permite interactuar fácilmente con sus métodos de E/S.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
