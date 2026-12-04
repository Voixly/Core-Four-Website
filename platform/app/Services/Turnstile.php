<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Turnstile
{
    public const SITE_KEY = '0x4AAAAAAGf3-MDIzjG7tir7';

    public static function siteKey(): string
    {
        return self::configured('services.turnstile.site_key', 'TURNSTILE_SITE_KEY') ?: self::SITE_KEY;
    }

    public function passes(Request $request, string $action): bool
    {
        $secret = self::configured('services.turnstile.secret', 'TURNSTILE_SECRET_KEY');
        if ($secret === '') {
            return true;
        }

        $token = $request->input('cf-turnstile-response');
        $hostnames = $this->hostnames();
        if (
            ! is_string($token)
            || $token === ''
            || strlen($token) > 2048
            || $hostnames === []
        ) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => (string) $request->ip(),
                ]);
            if (! $response->ok()) {
                return false;
            }
            $result = $response->json();
        } catch (\Throwable) {
            return false;
        }

        return is_array($result)
            && ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === $action
            && in_array($result['hostname'] ?? '', $hostnames, true);
    }

    /**
     * Config can be cached before Hostinger injects the panel variables.
     * The process environment is checked again on the request.
     */
    private static function configured(string $configKey, string $envKey): string
    {
        $candidates = [
            config($configKey),
            getenv($envKey),
            $_ENV[$envKey] ?? null,
            $_SERVER[$envKey] ?? null,
        ];
        foreach ($candidates as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return '';
    }

    /**
     * Hostnames for this deployment. A production URL does not add localhost.
     *
     * @return list<string>
     */
    private function hostnames(): array
    {
        $hosts = [];
        foreach (['app.url', 'app.public_url'] as $key) {
            $host = strtolower((string) parse_url((string) config($key), PHP_URL_HOST));
            if ($host === '') {
                continue;
            }
            $hosts[] = $host;
            if (in_array($host, ['localhost', '127.0.0.1'], true)) {
                $hosts[] = 'localhost';
                $hosts[] = '127.0.0.1';
                continue;
            }
            if (filter_var($host, FILTER_VALIDATE_IP) === false && ! str_starts_with($host, 'www.')) {
                $hosts[] = 'www.'.$host;
            }
        }

        return array_values(array_unique($hosts));
    }
}
