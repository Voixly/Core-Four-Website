<?php

namespace App\Support;

use App\Models\EmailSend;
use App\Models\ReviewMailLog;
use Illuminate\Database\Eloquent\Builder;

class EmailClickStats
{
    /**
     * @param  Builder<EmailSend>  $query
     * @return array{sent: int, clicked: int, clicks: int, rate: ?float, rate_label: string}
     */
    public static function forSends(Builder $query): array
    {
        EmailClickSchema::ensure();
        $sentQuery = (clone $query)->where('status', 'sent');
        $sent = (clone $sentQuery)->count();
        $clicked = EmailClickSchema::sends()
            ? (clone $sentQuery)->whereNotNull('clicked_at')->count()
            : 0;
        $clicks = EmailClickSchema::sends()
            ? (int) (clone $sentQuery)->sum('click_count')
            : 0;

        return self::pack($sent, $clicked, $clicks);
    }

    /**
     * @param  Builder<ReviewMailLog>  $query
     * @return array{sent: int, clicked: int, clicks: int, rate: ?float, rate_label: string}
     */
    public static function forReviewLogs(Builder $query): array
    {
        EmailClickSchema::ensure();
        ReviewMailSchema::ensure();
        $sentQuery = (clone $query)->where('status', 'sent');
        $sent = (clone $sentQuery)->count();
        $clicked = EmailClickSchema::reviews()
            ? (clone $sentQuery)->whereNotNull('clicked_at')->count()
            : 0;
        $clicks = EmailClickSchema::reviews()
            ? (int) (clone $sentQuery)->sum('click_count')
            : 0;

        return self::pack($sent, $clicked, $clicks);
    }

    /**
     * @return array{sent: int, clicked: int, clicks: int, rate: ?float, rate_label: string}
     */
    public static function pack(int $sent, int $clicked, int $clicks): array
    {
        $rate = $sent > 0 ? round(($clicked / $sent) * 100, 1) : null;

        return [
            'sent' => $sent,
            'clicked' => $clicked,
            'clicks' => $clicks,
            'rate' => $rate,
            'rate_label' => $rate === null ? '—' : number_format($rate, 1).'%',
        ];
    }
}
