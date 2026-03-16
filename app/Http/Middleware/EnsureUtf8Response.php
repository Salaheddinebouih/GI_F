<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUtf8Response
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // Force UTF-8 charset dans toutes les réponses
        if ($response->headers->has('Content-Type')) {
            $contentType = $response->headers->get('Content-Type');
            if (strpos($contentType, 'charset') === false) {
                $response->headers->set('Content-Type', $contentType . '; charset=utf-8');
            }
        } else {
            $response->headers->set('Content-Type', 'application/json; charset=utf-8');
        }
        
        return $response;
    }
}
