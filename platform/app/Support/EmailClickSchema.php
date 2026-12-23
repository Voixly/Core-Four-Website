<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EmailClickSchema
{
    private static bool $ready = false;

    public static function ensure(): void
    {
        if (self::$ready) {
            return;
        }

        if (Schema::hasTable('email_sends')) {
            if (! Schema::hasColumn('email_sends', 'clicked_at')) {
                Schema::table('email_sends', function (Blueprint $table) {
                    $table->timestamp('clicked_at')->nullable()->index();
                });
            }
            if (! Schema::hasColumn('email_sends', 'click_count')) {
                Schema::table('email_sends', function (Blueprint $table) {
                    $table->unsignedInteger('click_count')->default(0);
                });
            }
        }

        if (Schema::hasTable('review_mail_logs')) {
            if (! Schema::hasColumn('review_mail_logs', 'clicked_at')) {
                Schema::table('review_mail_logs', function (Blueprint $table) {
                    $table->timestamp('clicked_at')->nullable()->index();
                });
            }
            if (! Schema::hasColumn('review_mail_logs', 'click_count')) {
                Schema::table('review_mail_logs', function (Blueprint $table) {
                    $table->unsignedInteger('click_count')->default(0);
                });
            }
        }

        self::$ready = self::sends() && (! Schema::hasTable('review_mail_logs') || self::reviews());
    }

    public static function sends(): bool
    {
        return Schema::hasTable('email_sends')
            && Schema::hasColumn('email_sends', 'clicked_at')
            && Schema::hasColumn('email_sends', 'click_count');
    }

    public static function reviews(): bool
    {
        return Schema::hasTable('review_mail_logs')
            && Schema::hasColumn('review_mail_logs', 'clicked_at')
            && Schema::hasColumn('review_mail_logs', 'click_count');
    }
}
