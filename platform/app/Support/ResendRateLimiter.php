<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class ResendRateLimiter
{
    /**
     * Stay under Resend's 10 requests per second, with room for other mail
     * that can fire while a campaign run is already sending.
     */
    public const MAX_PER_SECOND = 8;

    public const MIN_GAP_SECONDS = 0.125;

    public static function wait(): void
    {
        if (! self::enabled()) {
            return;
        }

        $lock = Cache::lock('resend-api-rate', 15);

        try {
            $lock->block(15);
        } catch (\Throwable) {
            usleep(150000);

            return;
        }

        try {
            while (true) {
                $now = microtime(true);
                $hits = Cache::get('resend-api-hits', []);
                if (! is_array($hits)) {
                    $hits = [];
                }

                $hits = array_values(array_filter(
                    $hits,
                    fn ($hit) => is_numeric($hit) && (float) $hit > $now - 1
                ));
                $last = $hits === [] ? 0.0 : (float) $hits[array_key_last($hits)];
                $gapWait = $last > 0 ? ($last + self::MIN_GAP_SECONDS) - $now : 0.0;

                if (count($hits) < self::MAX_PER_SECOND && $gapWait <= 0) {
                    $hits[] = $now;
                    Cache::put('resend-api-hits', $hits, 5);

                    return;
                }

                $windowWait = count($hits) >= self::MAX_PER_SECOND
                    ? (((float) $hits[0]) + 1 - $now)
                    : 0.0;
                $sleepUs = (int) max(20000, ceil(max($gapWait, $windowWait) * 1000000));
                $lock->release();
                usleep($sleepUs);
                $lock->block(15);
            }
        } finally {
            $lock->release();
        }
    }

    /**
     * @template T
     *
     * @param  callable(): T  $send
     * @return T
     */
    public static function attempt(callable $send): mixed
    {
        $tries = 0;

        while (true) {
            try {
                return $send();
            } catch (\Throwable $e) {
                $tries++;
                if ($tries >= 4 || ! self::isRateLimited($e)) {
                    throw $e;
                }
                usleep(1100000);
            }
        }
    }

    public static function isRateLimited(\Throwable $e): bool
    {
        $message = strtolower($e->getMessage());

        return str_contains($message, 'too many requests')
            || str_contains($message, 'rate limit')
            || str_contains($message, '10 requests per second');
    }

    public static function enabled(): bool
    {
        return (string) config('mail.default') === 'resend';
    }
}
