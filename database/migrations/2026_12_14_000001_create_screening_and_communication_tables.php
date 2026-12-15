<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('questions')) {
            Schema::create('questions', function (Blueprint $table) {
                $table->integer('question_id', true);
                $table->text('question_text');
                $table->integer('question_order')->unique();
                $table->enum('expected_answer', ['yes', 'no']);
            });
        }

        if (!Schema::hasTable('screening_assessments')) {
            Schema::create('screening_assessments', function (Blueprint $table) {
                $table->integer('assessment_id', true);
                $table->integer('child_id');
                $table->string('admin_id', 20)->nullable();
                $table->date('date_completed');
                $table->integer('total_score')->default(0);
                $table->enum('risk_level', ['Low Risk', 'Medium Risk', 'High Risk'])->nullable();
                $table->enum('assessment_status', ['in_progress', 'completed'])->default('in_progress');

                $table->foreign('child_id')->references('child_id')->on('child_profiles')->onDelete('cascade');
                $table->foreign('admin_id')->references('admin_id')->on('ngo_admins')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('assessment_answers')) {
            Schema::create('assessment_answers', function (Blueprint $table) {
                $table->integer('assessment_id');
                $table->integer('question_id');
                $table->enum('parent_answer', ['yes', 'no']);

                $table->primary(['assessment_id', 'question_id']);
                $table->foreign('assessment_id')->references('assessment_id')->on('screening_assessments')->onDelete('cascade');
                $table->foreign('question_id')->references('question_id')->on('questions')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('referral_recommendations')) {
            Schema::create('referral_recommendations', function (Blueprint $table) {
                $table->integer('recommendation_id', true);
                $table->integer('assessment_id')->unique();
                $table->string('admin_id', 20)->nullable();
                $table->string('risk_category', 50);
                $table->text('follow_up_action');
                $table->enum('referral_status', ['pending', 'in_review', 'completed'])->default('pending');
                $table->date('date_issued');

                $table->foreign('assessment_id')->references('assessment_id')->on('screening_assessments')->onDelete('cascade');
                $table->foreign('admin_id')->references('admin_id')->on('ngo_admins')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('communication_boards')) {
            Schema::create('communication_boards', function (Blueprint $table) {
                $table->integer('board_id', true);
                $table->integer('child_id')->unique();
                $table->string('board_name', 100);
                $table->timestamp('last_updated')->useCurrent()->useCurrentOnUpdate();

                $table->foreign('child_id')->references('child_id')->on('child_profiles')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('visual_icons')) {
            Schema::create('visual_icons', function (Blueprint $table) {
                $table->integer('icon_id', true);
                $table->integer('board_id');
                $table->string('admin_id', 20)->nullable();
                $table->string('icon_label', 50);
                $table->string('image_path', 255);
                $table->string('audio_text', 150);
                $table->string('category', 50)->nullable();
                $table->boolean('is_custom')->default(false);

                $table->foreign('board_id')->references('board_id')->on('communication_boards')->onDelete('cascade');
                $table->foreign('admin_id')->references('admin_id')->on('ngo_admins')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visual_icons');
        Schema::dropIfExists('communication_boards');
        Schema::dropIfExists('referral_recommendations');
        Schema::dropIfExists('assessment_answers');
        Schema::dropIfExists('screening_assessments');
        Schema::dropIfExists('questions');
    }
};