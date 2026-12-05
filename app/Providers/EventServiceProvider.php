<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Asignación de eventos a listeners de la aplicación.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Registra los eventos de la aplicación.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determina si los eventos y listeners se descubren automáticamente.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
