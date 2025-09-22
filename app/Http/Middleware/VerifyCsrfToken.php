<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs excluidas del chequeo CSRF.
     *
     * Puedes usar 'mp/*' si quieres excluir todo el prefijo /mp.
     */
    protected $except = [
        'mp/webhook',
    ];
}
