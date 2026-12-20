<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateGrokbot
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        $expected = $this->expectedHash();
        if ($expected === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Grokbot API is not configured.',
            ], 503);
        }

        $provided = $this->providedKey($request);
        if ($provided === '' || ! hash_equals($expected, hash('sha256', $provided))) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        return $next($request);
    }

    private function expectedHash(): string
    {
        $hash = strtolower(trim((string) config('grokbot.key_hash')));
        if ($hash !== '') {
            return $hash;
        }

        $key = trim((string) config('grokbot.key'));

        return $key === '' ? '' : hash('sha256', $key);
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
