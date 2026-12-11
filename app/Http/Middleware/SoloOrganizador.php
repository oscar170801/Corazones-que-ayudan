<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SoloOrganizador
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->session()->get('es_organizador')) {
            return redirect()->route('organizador.login.form');
        }

        return $next($request);
    }
}
