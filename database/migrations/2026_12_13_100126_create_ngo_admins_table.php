
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ngo_admins', function (Blueprint $table) {
            $table->string('admin_id', 20)->primary();

            $table->string('username', 50)->unique();

            $table->string('admin_position', 100);

            $table->string('department', 100);

            $table->string('office_phone', 20)->nullable();

            $table->foreign('username')
                ->references('username')
                ->on('user_accounts')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ngo_admins');
    }
};
