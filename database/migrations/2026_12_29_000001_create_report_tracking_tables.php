<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $accountColumn = collect(Schema::getColumns('user_accounts'))->firstWhere('name', 'username');
        $accountCollation = $accountColumn['collation'] ?? null;

        Schema::create('reports', function (Blueprint $table) use ($accountCollation) {
            $table->bigIncrements('report_id');
            $table->string('username', 50)->collation($accountCollation);
            $table->string('report_type', 50);
            $table->string('report_name', 150);
            $table->string('report_scope', 20);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('file_format', 10);
            $table->string('file_path')->unique();
            $table->dateTime('generated_at')->index();
            $table->foreign('username')->references('username')->on('user_accounts')->restrictOnDelete();
        });

        Schema::create('report_assessments', function (Blueprint $table) {
            $table->unsignedBigInteger('report_id');
            $table->integer('assessment_id');
            $table->primary(['report_id', 'assessment_id']);
            $table->index('assessment_id');
            $table->foreign('report_id')->references('report_id')->on('reports')->cascadeOnDelete();
            $table->foreign('assessment_id')->references('assessment_id')->on('screening_assessments')->cascadeOnDelete();
        });

        Schema::create('report_download_histories', function (Blueprint $table) use ($accountCollation) {
            $table->bigIncrements('download_id');
            $table->unsignedBigInteger('report_id');
            $table->string('username', 50)->collation($accountCollation);
            $table->dateTime('downloaded_at')->index();
            $table->foreign('report_id')->references('report_id')->on('reports')->cascadeOnDelete();
            $table->foreign('username')->references('username')->on('user_accounts')->restrictOnDelete();
        });

        Schema::create('referral_follow_up_histories', function (Blueprint $table) use ($accountCollation) {
            $table->bigIncrements('history_id');
            $table->integer('recommendation_id');
            $table->string('username', 50)->collation($accountCollation);
            $table->string('previous_status', 20)->nullable();
            $table->string('new_status', 20);
            $table->text('remarks')->nullable();
            $table->dateTime('updated_at');
            $table->index(['recommendation_id', 'updated_at'], 'referral_history_recommendation_updated_index');
            $table->foreign('recommendation_id', 'referral_history_recommendation_fk')
                ->references('recommendation_id')->on('referral_recommendations')->cascadeOnDelete();
            $table->foreign('username')->references('username')->on('user_accounts')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_follow_up_histories');
        Schema::dropIfExists('report_download_histories');
        Schema::dropIfExists('report_assessments');
        Schema::dropIfExists('reports');
    }
};
