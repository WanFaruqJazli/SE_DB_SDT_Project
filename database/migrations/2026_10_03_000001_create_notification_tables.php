<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The account-based notification tables are created after the screening tables.
    }

    public function down(): void {}
};
