<?php

use App\Support\ResidentialEmailSchema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        ResidentialEmailSchema::ensure();
    }

    public function down(): void
    {
        // The columns stay. Unsubscribes and preview text should not be dropped on a rollback.
    }
};
