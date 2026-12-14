<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_accounts', function (Blueprint $table) {
            $table->string('username', 50)->primary();
            $table->string('u_name', 100);
            $table->string('u_email', 100)->unique();
            $table->string('u_password', 255);
            $table->enum('u_role', ['parent', 'ngo_admin']);
            $table->enum('u_acc_status', ['active', 'inactive', 'suspended'])
                ->nullable()
                ->default('active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_accounts');
    }
};
