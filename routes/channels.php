<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Canales de difusión
|--------------------------------------------------------------------------
|
| Aquí puedes registrar todos los canales de difusión de eventos que
| admite la aplicación. Los callbacks de autorización de cada canal
| se usan para comprobar si un usuario autenticado puede escucharlo.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
