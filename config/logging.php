<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;

return [

    /*
    |--------------------------------------------------------------------------
    | Canal de Registro Predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción define el canal de registro predeterminado que se usa al
    | escribir mensajes en los logs. El nombre especificado en esta opción
    | debe coincidir con uno de los canales definidos en el arreglo de
    | configuración de "channels".
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Canal de Registro de deprecaciones
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el canal de registro que se debe usar para registrar
    | advertencias sobre características obsoletas de PHP y bibliotecas.
    |
    | Esta opción permite dejar lista tu aplicación para versiones mayores
    | próximas de dependencias.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Canales de Registro
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar los canales de registro para tu aplicación. Out of
    | the box, Laravel utiliza la librería PHP Monolog. Esto da una variedad
    | de poderosos controladores de registro / formateadores parautilizar.
    |
    | Controladores disponibles: "single", "daily", "slack", "syslog",
    |                       "errorlog", "monolog",
    |                       "custom", "stack"
    |
    */

    'channels' => [

        'stack' => [

            'driver' => 'stack',
            'channels' => ['single'],
            'ignore_exceptions' => false,

        ],

        'single' => [

            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'daily' => [

            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
        ],

        'slack' => [

            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => 'Laravel Log',
            'emoji' => ':boom:',
            'level' => env('LOG_LEVEL', 'critical'),
        ],

        'papertrail' => [

            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [

                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
        ],

        'stderr' => [

            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [

                'stream' => 'php://stderr',
            ],
        ],

        'syslog' => [

            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'errorlog' => [

            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'null' => [

            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [

            'path' => storage_path('logs/laravel.log'),
        ],
    ],

];