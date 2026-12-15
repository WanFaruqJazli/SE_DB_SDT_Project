<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
            $table->boolean('reminders_enabled')->default(true);
        });
        // Minimal demo screening records; replace with the team's existing screening model when integrating.
        Schema::create('child_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('screening_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_profile_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('score');
            $table->string('risk_level');
            $table->date('reminder_due_at')->nullable();
            $table->timestamps();
        });
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_assessment_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->string('event_key')->nullable()->unique();
            $table->timestamps();
        });
        Schema::create('notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->unique(['notification_id', 'user_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('notification_recipients');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('screening_assessments');
        Schema::dropIfExists('child_profiles');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['is_admin', 'reminders_enabled']));
    }
};
