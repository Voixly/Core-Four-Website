<?php

namespace App\Support;

class MailRuntime
{
    /**
     * Hostinger panel variables often never reach Laravel config.
     * Re-read mail settings from the process environment and .env on each send.
     */
    public static function apply(): void
    {
        $mailer = self::read('MAIL_MAILER') ?: (string) config('mail.default', 'resend');
        $fromAddress = self::read('MAIL_FROM_ADDRESS') ?: (string) config('mail.from.address');
        $fromName = self::read('MAIL_FROM_NAME') ?: (string) config('mail.from.name');
        $key = self::resendKey();

        config([
            'mail.default' => $mailer !== '' ? $mailer : 'resend',
            'mail.from.address' => $fromAddress !== '' ? $fromAddress : 'hello@corefourroofing.com',
            'mail.from.name' => $fromName !== '' ? $fromName : 'Core Four Roofing',
        ]);

        if ($key !== '') {
            config(['services.resend.key' => $key]);
        }

        if (app()->bound('mail.manager')) {
            app('mail.manager')->purge();
        }
    }

    public static function resendKey(): string
    {
        foreach (['RESEND_API_KEY', 'RESEND_KEY'] as $envKey) {
            $value = self::read($envKey);
            if ($value !== '') {
                return $value;
            }
        }

        $configured = config('services.resend.key');

        return is_string($configured) ? trim($configured) : '';
    }

    public static function ready(): bool
    {
        $mailer = (string) config('mail.default');
        if (in_array($mailer, ['log', 'array'], true)) {
            return true;
        }

        if ($mailer === 'resend') {
            return self::resendKey() !== '';
        }

        return $mailer !== '';
    }

    private static function read(string $envKey): string
    {
        $candidates = [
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
