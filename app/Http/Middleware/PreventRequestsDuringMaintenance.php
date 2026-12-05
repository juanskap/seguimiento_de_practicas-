<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * URIs accesibles mientras el modo mantenimiento está activado.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];
}
