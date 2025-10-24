<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * ⚠️ SOLO PARA DESARROLLO. Luego borra 'login' de esta lista.
     *
     * @var array<int, string>
     */
    protected $except = [
        'login',
    ];
}
