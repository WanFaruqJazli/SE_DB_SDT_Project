<?php

namespace Tests\Feature\Concerns;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

trait UsesAwareSchema
{
    protected function useInMemoryDatabase(): void
    {
        foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'DB_URL' => ''] as $key => $value) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }

    protected function createAwareSchema(): void
    {
        Schema::create('user_accounts', function (Blueprint $t) {
            $t->string('username', 50)->primary();
            $t->string('u_name', 100);
            $t->string('u_email', 100)->unique();
            $t->string('u_password', 255);
            $t->string('u_role');
            $t->string('u_acc_status')->nullable()->default('active');
        });
        Schema::create('parents', function (Blueprint $t) {
            $t->string('parent_id', 20)->primary();
            $t->string('username', 50)->unique();
            $t->string('contact_no', 20);
            $t->text('address');
            $t->string('relationship_to_child', 50);
        });
        Schema::create('ngo_admins', function (Blueprint $t) {
            $t->string('admin_id', 20)->primary();
            $t->string('username', 50)->unique();
            $t->string('admin_position', 100);
            $t->string('department', 100);
            $t->string('office_phone', 20)->nullable();
        });
        Schema::create('child_profiles', function (Blueprint $t) {
            $t->increments('child_id');
            $t->string('parent_id', 20);
            $t->string('admin_id', 20)->nullable();
            $t->string('c_name', 100);
            $t->date('date_of_birth');
            $t->string('ic_num', 20)->unique();
            $t->string('gender');
            $t->text('medical_history')->nullable();
        });
        Schema::create('screening_assessments', function (Blueprint $t) {
            $t->increments('assessment_id');
            $t->integer('child_id');
            $t->string('admin_id', 20)->nullable();
            $t->date('date_completed');
            $t->integer('total_score')->nullable()->default(0);
            $t->string('risk_level')->nullable();
            $t->string('assessment_status')->nullable()->default('in_progress');
        });
        Schema::create('referral_recommendations', function (Blueprint $t) {
            $t->increments('recommendation_id');
            $t->integer('assessment_id')->unique();
            $t->string('admin_id', 20)->nullable();
            $t->string('risk_category', 50);
            $t->text('follow_up_action');
            $t->string('referral_status')->nullable()->default('pending');
            $t->date('date_issued');
        });
        Schema::create('communication_boards', function (Blueprint $t) {
            $t->increments('board_id');
            $t->integer('child_id')->unique();
            $t->string('board_name', 100);
            $t->timestamp('last_updated')->nullable()->useCurrent();
        });
        Schema::create('visual_icons', function (Blueprint $t) {
            $t->increments('icon_id');
            $t->integer('board_id');
            $t->string('admin_id', 20)->nullable();
            $t->string('icon_label', 50);
            $t->string('image_path', 255);
            $t->string('audio_text', 150);
            $t->string('category', 50)->nullable();
            $t->boolean('is_custom')->nullable()->default(false);
        });

        (require database_path('migrations/2026_12_14_000002_create_account_notification_tables.php'))->up();
    }

    protected function makeAccount(string $username, string $role, string $status = 'active'): User
    {
        DB::table('user_accounts')->insert([
            'username' => $username,
            'u_name' => ucfirst($username).' Name',
            'u_email' => $username.'@example.test',
            'u_password' => Hash::make('password'),
            'u_role' => $role,
            'u_acc_status' => $status,
        ]);

        return User::findOrFail($username);
    }

    protected function makeParent(string $username = 'parent_one', string $parentId = 'P001', string $contact = '012-3456789'): User
    {
        $user = $this->makeAccount($username, 'parent');
        DB::table('parents')->insert([
            'parent_id' => $parentId,
            'username' => $username,
            'contact_no' => $contact,
            'address' => '1 Jalan Test, Skudai, Johor',
            'relationship_to_child' => 'Mother',
        ]);

        return $user;
    }

    protected function makeAdmin(string $username = 'admin_one', string $adminId = 'ADM01'): User
    {
        $user = $this->makeAccount($username, 'ngo_admin');
        DB::table('ngo_admins')->insert([
            'admin_id' => $adminId,
            'username' => $username,
            'admin_position' => 'Early Intervention Coordinator',
            'department' => 'Child Support Unit',
            'office_phone' => '07-5551234',
        ]);

        return $user;
    }

    protected function makeChild(string $parentId, string $name, string $ic, ?string $adminId = null, string $dob = '2024-03-15'): int
    {
        return (int) DB::table('child_profiles')->insertGetId([
            'parent_id' => $parentId,
            'admin_id' => $adminId,
            'c_name' => $name,
            'date_of_birth' => $dob,
            'ic_num' => $ic,
            'gender' => 'Male',
            'medical_history' => 'No known allergies',
        ], 'child_id');
    }

    protected function makeAssessment(int $childId, string $date, string $risk, int $score, string $status = 'completed', ?string $adminId = null): int
    {
        return (int) DB::table('screening_assessments')->insertGetId([
            'child_id' => $childId,
            'admin_id' => $adminId,
            'date_completed' => $date,
            'total_score' => $score,
            'risk_level' => $risk,
            'assessment_status' => $status,
        ], 'assessment_id');
    }

    protected function makeReferral(int $assessmentId, string $risk = 'High Risk', ?string $adminId = null, string $status = 'pending'): int
    {
        return (int) DB::table('referral_recommendations')->insertGetId([
            'assessment_id' => $assessmentId,
            'admin_id' => $adminId,
            'risk_category' => $risk,
            'follow_up_action' => 'Consult a developmental specialist.',
            'referral_status' => $status,
            'date_issued' => '2026-12-01',
        ], 'recommendation_id');
    }
}
