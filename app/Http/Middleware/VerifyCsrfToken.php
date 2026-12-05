<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Rutas excluidas de la verificación CSRF.
     * El callback de ONLYOFFICE viene de un servicio externo y trae su propio token.
     *
     * @var array<int, string>
     */
    protected $except = [
        'onlyoffice/callback/*',
    ];
}
