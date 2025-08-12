<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    public function __construct(
        #[Config('app.api_key')] private readonly string $api_key
    ) {
        if (empty($this->api_key)) {
            throw new RuntimeException('API_KEY must be set');
        }
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $received_api_key = $request->headers->get('API-KEY');
        if (empty($received_api_key)) {
            throw new AuthorizationException();
        }
        // Use constant-time compare to avoid leaking key via timing attacks
        if (!hash_equals($this->api_key, $received_api_key)) {
            throw new AuthorizationException();
        }

        return $next($request);
    }
}
