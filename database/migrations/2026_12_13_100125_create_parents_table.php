<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parents', function (Blueprint $table) {
            $table->string('parent_id', 20)->primary();

            $table->string('username', 50)->unique();

            $table->string('contact_no', 20);

            $table->text('address');

            $table->string('relationship_to_child', 50);

            $table->foreign('username')
                ->references('username')
                ->on('user_accounts')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
