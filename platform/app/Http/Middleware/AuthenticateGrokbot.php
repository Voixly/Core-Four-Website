<?php

namespace App\Http\Middleware;

use App\Support\GrokbotKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateGrokbot
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        if (! GrokbotKey::configured()) {
            return response()->json([
                'ok' => false,
                'message' => 'Grokbot API is not configured.',
            ], 503);
        }

        $provided = $this->providedKey($request);
        if (! GrokbotKey::matches($provided)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        return $next($request);
    }

    private function providedKey(Request $request): string
    {
        $header = trim((string) $request->header('X-Grokbot-Key', ''));
        if ($header !== '') {
            return $header;
        }

        $bearer = $request->bearerToken();

        return is_string($bearer) ? trim($bearer) : '';
    }
}
