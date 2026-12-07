<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bao ve API AzinaNet bang header X-Api-Key so voi AZINANET_API_KEY trong .env.
 */
class ApiKeyAzinaNet
{
    public function handle(Request $request, Closure $next): Response
    {
        $khoaDung = config('azinanet.api_key');
        $khoaGui = $request->header('X-Api-Key');
        if (! is_string($khoaDung) || $khoaDung === '' || ! is_string($khoaGui) || ! hash_equals($khoaDung, $khoaGui)) {
            abort(401, 'Unauthorized');
        }

        return $next($request);
    }
}
