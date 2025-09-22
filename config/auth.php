<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    | web:     usuarios internos (tabla users)
    | clientes:clientes (tabla clientes)
    | proveedores: cuentas de proveedores (tabla proveedores_cuentas)
    */
    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],

        'clientes' => [
            'driver'   => 'session',
            'provider' => 'clientes',
        ],

        // 👇 NUEVO guard para proveedores
        'proveedores' => [
            'driver'   => 'session',
            'provider' => 'proveedores',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    | Indican de qué modelo/tabla salen los usuarios de cada guard.
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => env('AUTH_MODEL', App\Models\User::class),
        ],

        'clientes' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Clientes::class,
        ],

        // 👇 NUEVO provider para proveedores
        'proveedores' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Proveedor::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    | Puedes activar el bloque de proveedores si vas a usar "olvidé mi contraseña".
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire'   => 60,
            'throttle' => 60,
        ],

        // (Opcional) broker para proveedores
        'proveedores' => [
            'provider' => 'proveedores',
            'table'    => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
