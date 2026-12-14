<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_profiles', function (Blueprint $table) {
            $table->increments('child_id');

            $table->string('parent_id', 20);

            $table->string('admin_id', 20)->nullable();

            $table->string('c_name', 100);

            $table->date('date_of_birth');

            $table->string('ic_num', 20)->unique();

            $table->enum('gender', ['Male', 'Female']);

            $table->text('medical_history')->nullable();

            $table->foreign('parent_id')
                ->references('parent_id')
                ->on('parents')
                ->cascadeOnDelete();

            $table->foreign('admin_id')
                ->references('admin_id')
                ->on('ngo_admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_profiles');
    }
};
