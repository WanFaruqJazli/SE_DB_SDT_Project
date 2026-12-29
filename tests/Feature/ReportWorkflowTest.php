<?php

namespace Tests\Feature;

use App\Models\Report;
use Database\Seeders\ScreeningSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_completed_screening_can_be_reported_by_an_admin_and_downloaded_by_its_parent(): void
    {
        Storage::fake('local');
        $this->seed(ScreeningSeeder::class);
        $password = 'testing-password';

        $this->post(route('register.admin.store'), [
            'username' => 'report_admin', 'name' => 'Report Admin', 'email' => 'admin@example.test',
            'password' => $password, 'password_confirmation' => $password, 'department' => 'Screening',
            'admin_position' => 'Coordinator', 'office_phone' => '071234567',
        ])->assertRedirect('/')->assertSessionHasNoErrors();
        $this->post(route('register.parent.store'), [
            'username' => 'report_parent', 'name' => 'Report Parent', 'email' => 'parent@example.test',
            'password' => $password, 'password_confirmation' => $password, 'contact_no' => '0123456789',
            'address_line1' => 'Test Address', 'city' => 'Skudai', 'postcode' => '81300', 'state' => 'Johor',
            'relationship_to_child' => 'Parent',
        ])->assertRedirect('/')->assertSessionHasNoErrors();
        $this->post(route('login.submit'), [
            'username' => 'report_parent', 'password' => $password, 'role' => 'parent',
        ])->assertRedirect('/dashboard');
        $this->post(route('children.store'), [
            'c_name' => 'Screening Child', 'date_of_birth' => now()->subMonths(20)->toDateString(),
            'ic_num' => '012345678901', 'gender' => 'Female',
        ])->assertRedirect(route('children.index'))->assertSessionHasNoErrors();

        $childId = DB::table('child_profiles')->soleValue('child_id');
        $answers = DB::table('questions')->pluck('expected_answer', 'question_id')
            ->map(fn (string $answer) => $answer === 'yes' ? 'no' : 'yes')->all();
        $this->post(route('screening.store', $childId), ['answers' => $answers])->assertRedirect()->assertSessionHasNoErrors();
        $assessmentId = DB::table('screening_assessments')->soleValue('assessment_id');
        $this->assertDatabaseHas('screening_assessments', [
            'assessment_id' => $assessmentId, 'assessment_status' => 'completed', 'risk_level' => 'High Risk',
        ]);
        $this->assertDatabaseHas('notifications', ['assessment_id' => $assessmentId, 'n_type' => 'High-Risk Case Alert']);
        $this->get(route('screening.reports.index'))->assertOk()->assertSee('No reports have been prepared');

        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login.submit'), [
            'username' => 'report_admin', 'password' => $password, 'role' => 'ngo_admin',
        ])->assertRedirect('/dashboard');
        $this->post(route('reports.generate'), [
            'report_type' => 'mchat-assessment', 'assessment_id' => $assessmentId,
        ])->assertRedirect(route('reports.archive'))->assertSessionHasNoErrors();
        $report = Report::sole();
        $this->assertDatabaseHas('report_assessments', ['report_id' => $report->report_id, 'assessment_id' => $assessmentId]);
        $this->post(route('logout'))->assertRedirect();

        $this->post(route('login.submit'), [
            'username' => 'report_parent', 'password' => $password, 'role' => 'parent',
        ])->assertRedirect('/dashboard');
        $this->get(route('screening.reports.index'))->assertOk()->assertSee('Screening Child');
        $pdf = $this->get(route('screening.reports.download', $report->report_id))->assertOk()->assertDownload($report->filename());
        $this->assertStringStartsWith('%PDF-', $pdf->streamedContent());
        $this->assertDatabaseHas('report_download_histories', ['report_id' => $report->report_id, 'username' => 'report_parent']);
    }
}
