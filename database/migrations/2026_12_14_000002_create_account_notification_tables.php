<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notification_recipients')) {
            $accountColumn = collect(Schema::getColumns('user_accounts'))->firstWhere('name', 'username');

            Schema::create('notification_recipients', function (Blueprint $table) use ($accountColumn) {
                $table->integer('recipient_id', true);
                $table->string('username', 50)->collation($accountColumn['collation'] ?? null)->unique();
                $table->string('r_name', 100);
                $table->string('r_email', 100);
                $table->date('date_received')->nullable();
                $table->time('time_received')->nullable();
                $table->foreign('username')->references('username')->on('user_accounts')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->integer('notification_id', true);
                $table->integer('assessment_id')->nullable();
                $table->integer('recipient_id');
                $table->date('n_date');
                $table->time('n_time');
                $table->enum('n_status', ['unread', 'read'])->default('unread');
                $table->string('n_type', 50);
                $table->text('n_message');
                $table->foreign('assessment_id')->references('assessment_id')->on('screening_assessments')->nullOnDelete();
                $table->foreign('recipient_id')->references('recipient_id')->on('notification_recipients')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('notification_recipients');
    }
};
