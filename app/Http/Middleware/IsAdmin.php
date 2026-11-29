<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('api')->user();

        if (!$user || $user->rol_id !== 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Acceso denegado. Solo el dueño de bodega (Administrador) puede realizar esta acción.',
            ], 403);
        }

        return $next($request);
    }
}