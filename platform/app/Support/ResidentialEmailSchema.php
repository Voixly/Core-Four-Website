<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResidentialEmailSchema
{
    private static bool $ready = false;

    public static function ensure(): void
    {
        if (self::$ready || ! Schema::hasTable('leads') || ! Schema::hasTable('email_steps')) {
            return;
        }

        if (! Schema::hasColumn('leads', 'email_unsubscribed_at')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->timestamp('email_unsubscribed_at')->nullable();
            });
        }

        if (! Schema::hasColumn('email_steps', 'preview')) {
            Schema::table('email_steps', function (Blueprint $table) {
                $table->string('preview', 190)->nullable();
            });
        }

        self::$ready = true;
    }
}
