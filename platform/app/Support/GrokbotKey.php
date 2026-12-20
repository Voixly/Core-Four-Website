<?php

namespace App\Support;

class GrokbotKey
{
    /**
     * SHA-256 of the Grokbot API key. The raw key stays with Grokbot.
     * Hostinger panel variables often never reach PHP, so this hash is the fallback.
     */
    public const DEFAULT_HASH = '7d472d12f8efb803b4fb159230f44eae22c8144176ee6868e0192094a4ea60ee';

    public static function configured(): bool
    {
        return self::expectedHash() !== '';
    }

    public static function expectedHash(): string
    {
        $hash = strtolower(self::read('grokbot.key_hash', 'GROKBOT_API_KEY_HASH'));
        if ($hash !== '') {
            return $hash;
        }

        $key = self::read('grokbot.key', 'GROKBOT_API_KEY');
        if ($key !== '') {
            return hash('sha256', $key);
        }

        return self::DEFAULT_HASH;
    }

    public static function matches(string $provided): bool
    {
        $expected = self::expectedHash();
        $provided = trim($provided);

        return $expected !== '' && $provided !== '' && hash_equals($expected, hash('sha256', $provided));
    }

    /**
     * Hostinger panel variables do not always reach Laravel config.
     * Check the process environment and the .env file on the request.
     */
    private static function read(string $configKey, string $envKey): string
    {
        $candidates = [
            config($configKey),
            getenv($envKey),
            $_ENV[$envKey] ?? null,
            $_SERVER[$envKey] ?? null,
            self::fromEnvFile($envKey),
        ];

        foreach ($candidates as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return '';
    }

    private static function fromEnvFile(string $envKey): string
    {
        $file = base_path('.env');
        if (! is_file($file)) {
            return '';
        }

        $lines = @file($file, FILE_IGNORE_NEW_LINES);
        if (! is_array($lines)) {
            return '';
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            if (trim($key) !== $envKey) {
                continue;
            }
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            return trim($value);
        }

        return '';
    }
}
