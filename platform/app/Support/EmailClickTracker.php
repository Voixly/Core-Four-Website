<?php

namespace App\Support;

use App\Models\EmailSend;
use App\Models\ReviewMailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class EmailClickTracker
{
    public static function forSend(?EmailSend $send, ?string $destination): ?string
    {
        if (! $destination) {
            return $destination;
        }

        if (! $send?->exists || ! $send->id) {
            return $destination;
        }

        return self::signed('send', (int) $send->id, $destination);
    }

    public static function forReview(?ReviewMailLog $log, ?string $destination): ?string
    {
        if (! $destination) {
            return $destination;
        }

        if (! $log?->exists || ! $log->id) {
            return $destination;
        }

        return self::signed('review', (int) $log->id, $destination);
    }

    public static function record(string $kind, int $id): void
    {
        EmailClickSchema::ensure();

        if ($kind === 'send') {
            $send = EmailSend::query()->find($id);
            if (! $send) {
                return;
            }
            $send->forceFill([
                'clicked_at' => $send->clicked_at ?? now(),
                'click_count' => (int) $send->click_count + 1,
            ])->save();

            return;
        }

        if ($kind === 'review') {
            ReviewMailSchema::ensure();
            $log = ReviewMailLog::query()->find($id);
            if (! $log) {
                return;
            }
            $log->forceFill([
                'clicked_at' => $log->clicked_at ?? now(),
                'click_count' => (int) $log->click_count + 1,
            ])->save();
        }
    }

    public static function allowedDestination(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower((string) $parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower((string) $parts['host']);
        if (! in_array($host, self::allowedHosts(), true)) {
            return null;
        }

        return $url;
    }

    public static function shouldCount(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        $purpose = strtolower((string) ($request->headers->get('Sec-Purpose') ?: $request->headers->get('Purpose') ?: ''));

        return ! str_contains($purpose, 'prefetch') && ! str_contains($purpose, 'preview');
    }

    private static function signed(string $kind, int $id, string $destination): string
    {
        EmailClickSchema::ensure();

        return URL::signedRoute('email.click', [
            'kind' => $kind,
            'id' => $id,
            'to' => $destination,
        ]);
    }

    /**
     * @return list<string>
     */
    private static function allowedHosts(): array
    {
        $hosts = [
            'corefourroofing.com',
            'www.corefourroofing.com',
            parse_url((string) config('app.url'), PHP_URL_HOST),
            parse_url(SiteSeo::origin(), PHP_URL_HOST),
        ];

        try {
            $hosts[] = request()?->getHost();
        } catch (\Throwable) {
            // CLI sends still wrap links with the configured hosts.
        }

        return array_values(array_unique(array_filter(array_map(
            fn ($host) => strtolower((string) $host),
            $hosts
        ))));
    }
}
