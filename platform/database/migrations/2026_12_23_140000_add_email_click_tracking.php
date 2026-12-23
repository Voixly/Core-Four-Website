<?php

use App\Support\EmailClickSchema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        EmailClickSchema::ensure();
    }

    public function down(): void
    {
        // Click history stays so a rollback does not wipe rates.
    }
};
