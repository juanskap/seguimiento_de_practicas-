<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Comprobar si la aplicación está en mantenimiento
|--------------------------------------------------------------------------
|
| Si la aplicación está en modo mantenimiento / demostración con el comando
| "down", cargaremos este archivo para mostrar el contenido pregenerado
| en lugar de iniciar el framework, lo que podría provocar una excepción.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Registrar el autocargador
|--------------------------------------------------------------------------
|
| Composer proporciona un cargador de clases generado automáticamente para
| esta aplicación. Solo debemos usarlo: lo requerimos aquí para no tener
| que cargar nuestras clases manualmente.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Ejecutar la aplicación
|--------------------------------------------------------------------------
|
| Con la aplicación lista, podemos manejar la petición entrante usando
| el kernel HTTP de la aplicación. Luego enviamos la respuesta de vuelta
| al navegador del cliente para que pueda usar la aplicación.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
