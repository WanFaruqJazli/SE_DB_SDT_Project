<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ScreeningModuleTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        putenv('DB_CONNECTION=mysql');
        putenv('DB_DATABASE=aware_db');
        $_ENV['DB_CONNECTION'] = 'mysql';
        $_ENV['DB_DATABASE'] = 'aware_db';

        parent::setUp();
    }

    private function defaultColumnValue($col, array $overrides = [])
    {
        if (array_key_exists($col->Field, $overrides)) {
            return $overrides[$col->Field];
        }
        if ($col->Null === 'YES' || $col->Default !== null) {
            return null;
        }
        if (str_starts_with(strtolower($col->Type), 'enum(')) {
            preg_match("/enum\('([^']+)'/", $col->Type, $matches);
            return $matches[1] ?? 'Parent';
        }
        if (str_contains($col->Type, 'date')) {
            return now()->toDateString();
        }
        if (str_contains($col->Type, 'int')) {
            return 1;
        }
        return 'Test';
    }

    public function test_guest_is_redirected_to_login(): void
    {
        if (!Route::has('login')) {
            Route::get('/login', fn () => 'Login')->name('login');
            app('router')->getRoutes()->refreshNameLookups();
        }

        $response = $this->get('/screening');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_parent_can_submit_screening_and_calculate_score(): void
    {
        $username = 'test_parent_' . rand(1000, 9999);

        // 1. Insert into 'user_accounts'
        if (Schema::hasTable('user_accounts')) {
            $uaCols = DB::select('DESCRIBE user_accounts');
            $uaData = [];
            foreach ($uaCols as $col) {
                if ($col->Extra === 'auto_increment') continue;
                $val = $this->defaultColumnValue($col, [
                    'username'   => $username,
                    'u_name'     => 'Test Parent',
                    'u_email'    => $username . '@example.com',
                    'u_password' => Hash::make('password'),
                    'u_role'     => 'Parent',
                ]);
                if ($val !== null) {
                    $uaData[$col->Field] = $val;
                }
            }
            DB::table('user_accounts')->insert($uaData);
        }

        $user = User::factory()->make(['username' => $username, 'name' => 'Test Parent']);

        // 2. Insert into 'parents'
        $parentId = 'P_TEST_' . rand(100, 999);
        if (Schema::hasTable('parents')) {
            $parentCols = DB::select('DESCRIBE parents');
            $parentData = [];
            $isAutoInc = false;

            foreach ($parentCols as $col) {
                if ($col->Extra === 'auto_increment') {
                    $isAutoInc = true;
                    continue;
                }
                $val = $this->defaultColumnValue($col, [
                    'parent_id' => $parentId,
                    'username'  => $username,
                ]);
                if ($val !== null) {
                    $parentData[$col->Field] = $val;
                }
            }

            if ($isAutoInc) {
                $parentId = DB::table('parents')->insertGetId($parentData);
            } else {
                DB::table('parents')->insert($parentData);
            }
        }

        // 3. Insert into 'child_profiles' (admin_id is nullable, so leave it null)
        $childCols = DB::select('DESCRIBE child_profiles');
        $childData = [];
        $childAutoInc = false;
        $childId = 'C_TEST_' . rand(100, 999);

        foreach ($childCols as $col) {
            if ($col->Extra === 'auto_increment') {
                $childAutoInc = true;
                continue;
            }
            $val = $this->defaultColumnValue($col, [
                'child_id'      => $childId,
                'parent_id'     => $parentId,
                'admin_id'      => null,
                'c_name'        => 'Test Toddler',
                'date_of_birth' => now()->subMonths(24)->toDateString(),
                'ic_num'        => '990101010001',
                'gender'        => 'Male',
            ]);
            if ($val !== null) {
                $childData[$col->Field] = $val;
            }
        }

        if ($childAutoInc) {
            $childId = DB::table('child_profiles')->insertGetId($childData);
        } else {
            DB::table('child_profiles')->insert($childData);
        }

        // 4. Build 20 answers from real DB questions (3 wrong => Medium Risk)
        $questions = Question::orderBy('question_order')->get();
        $answers = [];
        foreach ($questions as $index => $q) {
            $expected = strtolower($q->expected_answer);
            if ($index < 3) {
                $answers[$q->question_id] = ($expected === 'yes') ? 'no' : 'yes';
            } else {
                $answers[$q->question_id] = $expected;
            }
        }

        // 5. Submit screening as authenticated parent
        $response = $this->actingAs($user)->post("/screening/child/{$childId}/submit", [
            'answers' => $answers,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('screening_assessments', [
            'child_id' => $childId,
            'total_score' => 3,
            'risk_level' => 'Medium Risk',
        ]);
    }
}