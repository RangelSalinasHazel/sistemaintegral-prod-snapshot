<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Disco predeterminado. En producción usaremos "public" para que
    | Storage::url($path) genere /storage/... correctamente.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Configura tantos discos como necesites. Mantengo "local" como un
    | almacenamiento privado y "public" para archivos servidos públicamente.
    |
    | Drivers soportados: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        // Almacenamiento PRIVADO (no público)
        'local' => [
            'driver'     => 'local',
            'root'       => storage_path('app/private'),
            'visibility' => 'private',
            'serve'      => true,   // disponible en Laravel recientes; ok dejarlo como lo tenías
            'throw'      => false,
        ],

        // Almacenamiento PÚBLICO (se sirve vía /storage)
        'public' => [
            'driver'     => 'local',
            'root'       => storage_path('app/public'),
            'url'        => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw'      => false,
        ],

        's3' => [
            'driver'                  => 's3',
            'key'                     => env('AWS_ACCESS_KEY_ID'),
            'secret'                  => env('AWS_SECRET_ACCESS_KEY'),
            'region'                  => env('AWS_DEFAULT_REGION'),
            'bucket'                  => env('AWS_BUCKET'),
            'url'                     => env('AWS_URL'),
            'endpoint'                => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw'                   => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Enlaces simbólicos creados por `php artisan storage:link`.
    | En tu hosting ya creamos además el enlace manual en public_html.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
