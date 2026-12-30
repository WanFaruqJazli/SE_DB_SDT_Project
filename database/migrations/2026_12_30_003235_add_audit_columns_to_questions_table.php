<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'last_updated')) {
                $table->timestamp('last_updated')->nullable()->after('expected_answer');
            }
            if (!Schema::hasColumn('questions', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('last_updated');
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['last_updated', 'updated_by']);
        });
    }
};