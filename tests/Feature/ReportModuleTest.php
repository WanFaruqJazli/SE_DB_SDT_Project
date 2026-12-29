<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\UsesAwareSchema;
use Tests\TestCase;

class ReportModuleTest extends TestCase
{
    use UsesAwareSchema;

    protected function setUp(): void
    {
        $this->useInMemoryDatabase();
        parent::setUp();
        $this->createAwareSchema();
        (require database_path('migrations/2026_12_14_000001_create_screening_and_communication_tables.php'))->up();
        (require database_path('migrations/2026_12_29_000001_create_report_tracking_tables.php'))->up();
        Storage::fake('local');
    }

    private function seedScreenings(): array
    {
        $this->makeParent('parent_one', 'P001', '012-3456789');
        $aiman = $this->makeChild('P001', 'Aiman Hakim', '240315015543');
        $sara = $this->makeChild('P001', 'Sara Lee', '230101015544');
        $danial = $this->makeChild('P001', 'Danial Omar', '220505015545');

        $ids = [
            'aiman_high' => $this->makeAssessment($aiman, '2026-12-05', 'High Risk', 12),
            'sara_low' => $this->makeAssessment($sara, '2026-12-03', 'Low Risk', 1),
            'danial_med' => $this->makeAssessment($danial, '2026-11-10', 'Medium Risk', 5),
            'danial_high' => $this->makeAssessment($danial, '2026-12-10', 'High Risk', 9),
            'sara_draft_high' => $this->makeAssessment($sara, '2026-12-11', 'High Risk', 15, 'in_progress'),
        ];

        return compact('aiman', 'sara', 'danial') + $ids;
    }

    public function test_guest_cannot_access_report_dashboard(): void
    {
        $this->get(route('reports.dashboard'))->assertRedirect(route('login'));
        $this->get(route('reports.high_risk.pdf'))->assertRedirect(route('login'));
        $this->patch(route('reports.referrals.update_status', 1), ['referral_status' => 'completed'])->assertRedirect(route('login'));
    }

    public function test_parent_cannot_access_admin_reports(): void
    {
        $parent = $this->makeParent();

        foreach (['reports.dashboard', 'reports.high_risk', 'reports.high_risk.pdf', 'reports.records', 'reports.referrals.index'] as $route) {
            $this->actingAs($parent)->get(route($route))->assertForbidden();
        }
    }

    public function test_ngo_admin_can_access_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('reports.dashboard'))
            ->assertOk()
            ->assertSee('Report Dashboard')
            ->assertSee('Risk Distribution');
    }

    public function test_inactive_admin_is_blocked(): void
    {
        $user = $this->makeAccount('admin_off', 'ngo_admin', 'suspended');

        $this->actingAs($user)->get(route('reports.dashboard'))->assertForbidden();
    }

    public function test_dashboard_statistics_only_count_completed_assessments(): void
    {
        $this->seedScreenings();

        $stats = app(ReportService::class)->dashboardStatistics();

        $this->assertSame(4, $stats['total']);
        $this->assertSame(1, $stats['low']);
        $this->assertSame(1, $stats['medium']);
        $this->assertSame(2, $stats['high']);
        $this->assertSame(50.0, $stats['distribution']['High Risk']['percent']);
        $this->assertSame(25.0, $stats['distribution']['Low Risk']['percent']);
        $this->assertSame(
            $stats['total'],
            $stats['low'] + $stats['medium'] + $stats['high'],
            'Risk distribution must add up to the total'
        );

        $this->actingAs($this->makeAdmin())->get(route('reports.dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['data-testid="stat-total"', '4'], false)
            ->assertSeeInOrder(['data-testid="stat-high"', '2'], false);
    }

    public function test_date_filter_limits_statistics_inclusively(): void
    {
        $this->seedScreenings();
        $service = app(ReportService::class);

        $dec = $service->dashboardStatistics('2026-12-01', '2026-12-10');
        $this->assertSame(3, $dec['total']);
        $this->assertSame(0, $dec['medium']);
        $this->assertSame(2, $dec['high']);

        $nov = $service->dashboardStatistics('2026-11-01', '2026-11-30');
        $this->assertSame(1, $nov['total']);
        $this->assertSame(1, $nov['medium']);

        $sameDay = $service->dashboardStatistics('2026-12-05', '2026-12-05');
        $this->assertSame(1, $sameDay['total']);

        $this->actingAs($this->makeAdmin())
            ->get(route('reports.dashboard', ['start_date' => '2026-11-01', 'end_date' => '2026-11-30']))
            ->assertOk()
            ->assertSeeInOrder(['data-testid="stat-total"', '1'], false);
    }

    public function test_invalid_date_range_is_rejected(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->from(route('reports.dashboard'))
            ->get(route('reports.dashboard', ['start_date' => '2026-12-10', 'end_date' => '2026-12-01']))
            ->assertRedirect(route('reports.dashboard'))
            ->assertSessionHasErrors('end_date');

        $this->actingAs($admin)
            ->get(route('reports.dashboard', ['start_date' => 'not-a-date']))
            ->assertSessionHasErrors('start_date');
    }

    public function test_high_risk_report_only_lists_completed_high_risk_with_child_and_parent(): void
    {
        $ids = $this->seedScreenings();

        $rows = app(ReportService::class)->highRiskChildren();

        $this->assertCount(2, $rows);
        $this->assertEqualsCanonicalizing([$ids['aiman_high'], $ids['danial_high']], $rows->pluck('assessment_id')->all());
        $this->assertTrue($rows->every(fn ($r) => $r->risk_level === 'High Risk' && $r->assessment_status === 'completed'));

        $aiman = $rows->firstWhere('assessment_id', $ids['aiman_high']);
        $this->assertSame('Aiman Hakim', $aiman->c_name);
        $this->assertSame('240315015543', $aiman->ic_num);
        $this->assertSame('P001', $aiman->parent_id);
        $this->assertSame('012-3456789', $aiman->contact_no);
        $this->assertSame('Mother', $aiman->relationship_to_child);
        $this->assertSame('parent_one@example.test', $aiman->u_email);
        $this->assertNotSame('-', $aiman->age);

        $this->actingAs($this->makeAdmin())->get(route('reports.high_risk'))
            ->assertOk()
            ->assertSee('Aiman Hakim')
            ->assertSee('Danial Omar')
            ->assertSee('012-3456789')
            ->assertDontSee('Sara Lee')
            ->assertSee('Export PDF');
    }

    public function test_empty_high_risk_report_shows_message(): void
    {
        $this->seedScreenings();

        $this->actingAs($this->makeAdmin())
            ->get(route('reports.high_risk', ['start_date' => '2026-01-01', 'end_date' => '2026-01-31']))
            ->assertOk()
            ->assertSee('No high-risk cases found')
            ->assertDontSee('Export PDF');
    }

    public function test_pdf_export_returns_a_real_pdf_within_five_seconds(): void
    {
        $this->seedScreenings();
        $admin = $this->makeAdmin();

        $started = microtime(true);
        $response = $this->actingAs($admin)->post(route('reports.high_risk.export'));
        $elapsed = microtime(true) - $started;

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=high-risk-children-report-', $response->headers->get('Content-Disposition'));

        $body = $response->streamedContent();
        $this->assertStringStartsWith('%PDF-', $body);
        $this->assertStringContainsString('%%EOF', substr($body, -32));
        $this->assertGreaterThan(1500, strlen($body));
        $this->assertLessThan(5.0, $elapsed, 'BR10: the report must be generated within 5 seconds');
        $report = Report::sole();
        $this->assertDatabaseHas('report_download_histories', ['report_id' => $report->report_id, 'username' => $admin->username]);
    }

    public function test_admin_can_generate_all_six_report_types_and_view_the_archive(): void
    {
        $ids = $this->seedScreenings();
        $admin = $this->makeAdmin();
        $this->makeReferral($ids['aiman_high']);
        $this->actingAs($admin);

        foreach (Report::TYPES as $type => $name) {
            $this->post(route('reports.generate'), [
                'report_type' => $type,
                'child_id' => $ids['aiman'],
                'assessment_id' => $ids['aiman_high'],
            ])->assertRedirect(route('reports.archive'))->assertSessionHasNoErrors();

            $report = Report::where('report_type', $type)->sole();
            $this->assertSame($admin->username, $report->username);
            $this->assertSame($name, $report->report_name);
            $this->assertGreaterThan(0, $report->assessments()->count());
            $this->assertStringStartsWith('%PDF-', Storage::disk('local')->get($report->file_path));
        }

        $this->get(route('reports.archive'))->assertOk()->assertSee('Generated reports')->assertSee('Download history');
        $this->assertDatabaseCount('report_download_histories', 0);
    }

    public function test_archive_options_show_completed_screenings_and_preserve_a_preselected_assessment(): void
    {
        $ids = $this->seedScreenings();
        $this->makeChild('P001', 'Unscreened Child', '240315015548');

        $this->actingAs($this->makeAdmin())->get(route('reports.archive', [
            'report_type' => 'mchat-assessment',
            'assessment_id' => $ids['aiman_high'],
        ]))->assertOk()
            ->assertViewHas('childOptions', fn ($options) => $options->count() === 3 && $options->has($ids['aiman']))
            ->assertViewHas('assessmentOptions', fn ($options) => $options->has($ids['aiman_high']) && ! $options->has($ids['sara_draft_high']))
            ->assertViewHas('selection', fn ($selection) => (int) $selection['assessment_id'] === $ids['aiman_high']);
    }

    public function test_archive_shows_child_names_and_screening_coverage_independently_of_activity_dates(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-12-29 10:00:00'));
        $ids = $this->seedScreenings();
        $this->makeAssessment($ids['aiman'], '2026-12-06', 'Medium Risk', 6);
        $this->actingAs($this->makeAdmin())->post(route('reports.generate'), [
            'report_type' => 'child-screening-history',
            'child_id' => $ids['aiman'],
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-22',
        ])->assertRedirect(route('reports.archive'))->assertSessionHasNoErrors();

        $report = Report::sole();
        $this->get(route('reports.archive', ['start_date' => '2026-12-29', 'end_date' => '2026-12-29']))->assertOk()
            ->assertSee('Screening start date')->assertSee('Activity start date')
            ->assertSee('name="start_date" type="date" value=""', false)
            ->assertSee('id="start_date" name="start_date" value="2026-12-29"', false)
            ->assertSee('Screening dates covered')->assertSee('05 Dec 2026 – 06 Dec 2026')
            ->assertViewHas('childrenByReport', fn ($names) => $names->get($report->report_id) === 'Aiman Hakim');

        $this->get(route('reports.archive', ['start_date' => '2026-12-05', 'end_date' => '2026-12-06']))->assertOk()
            ->assertSee('No generated reports in this period.');
    }

    public function test_parent_can_download_only_their_child_reports_and_each_download_is_logged(): void
    {
        $owner = $this->makeParent('owner', 'P100');
        $other = $this->makeParent('other', 'P200');
        $admin = $this->makeAdmin();
        $child = $this->makeChild('P100', 'Owner Child', '240315015546');
        $otherChild = $this->makeChild('P200', 'Other Child', '240315015547');
        $assessment = $this->makeAssessment($child, '2026-12-05', 'High Risk', 12);
        $otherAssessment = $this->makeAssessment($otherChild, '2026-12-05', 'High Risk', 10);

        $this->actingAs($admin)->post(route('reports.generate'), [
            'report_type' => 'mchat-assessment', 'assessment_id' => $assessment,
        ])->assertRedirect(route('reports.archive'))->assertSessionHasNoErrors();
        $childReport = Report::where('report_type', 'mchat-assessment')->sole();
        $this->post(route('reports.generate'), ['report_type' => 'high-risk-children'])->assertSessionHasNoErrors();
        $organisationReport = Report::where('report_type', 'high-risk-children')->sole();

        $download = route('screening.reports.download', $childReport->report_id);
        $this->actingAs($other)->get($download)->assertNotFound();
        $this->actingAs($owner)->post(route('reports.generate'), ['report_type' => 'screening-summary'])->assertForbidden();
        $this->get(route('screening.reports.download', $organisationReport->report_id))->assertNotFound();
        $this->get(route('screening.reports.index'))->assertOk()->assertSee('Owner Child')->assertDontSee('High-Risk Children Report');
        $this->head($download)->assertOk();
        $this->assertDatabaseCount('report_download_histories', 0);

        $response = $this->get($download)->assertOk()->assertDownload($childReport->filename());
        $this->assertStringStartsWith('%PDF-', $response->streamedContent());
        $this->assertDatabaseHas('report_download_histories', ['report_id' => $childReport->report_id, 'username' => $owner->username]);

        $childReport->assessments()->attach($otherAssessment);
        $this->get($download)->assertNotFound();
        $childReport->assessments()->detach($otherAssessment);
        Storage::disk('local')->delete($childReport->file_path);
        $this->get($download)->assertNotFound();
        $this->assertDatabaseCount('report_download_histories', 1);

        $this->actingAs($admin)->get(route('reports.archive'))->assertOk()->assertSee('Owner Name')->assertSee('Parent');
    }

    public function test_referral_history_records_status_changes_and_remarks_without_duplicating_retries(): void
    {
        $ids = $this->seedScreenings();
        $referral = $this->makeReferral($ids['aiman_high']);
        $admin = $this->makeAdmin();
        $url = route('reports.referrals.update_status', $referral);

        $this->actingAs($admin)->patch($url, [
            'referral_status' => 'in_review', 'remarks' => 'Appointment requested.',
        ])->assertRedirect();
        $this->patch($url, ['referral_status' => 'in_review'])->assertRedirect();

        $this->assertDatabaseCount('referral_follow_up_histories', 1);
        $this->assertDatabaseHas('referral_follow_up_histories', [
            'recommendation_id' => $referral,
            'username' => $admin->username,
            'previous_status' => 'pending',
            'new_status' => 'in_review',
            'remarks' => 'Appointment requested.',
        ]);
        $this->get(route('reports.referrals.show', $referral))->assertOk()->assertSee('Appointment requested.');

        $this->patch($url, ['referral_status' => 'in_review', 'remarks' => 'Parent called back.'])->assertRedirect();
        $this->get(route('reports.referrals.show', $referral))->assertOk()
            ->assertSee('Added a note')->assertSee('Follow-up note')->assertSee('Parent called back.')
            ->assertDontSee('In Review → In Review');
    }

    public function test_referral_queue_prioritizes_risk_within_each_status(): void
    {
        $ids = $this->seedScreenings();
        $high = $this->makeReferral($ids['aiman_high']);
        $low = $this->makeReferral($ids['sara_low'], 'Low Risk');
        $medium = $this->makeReferral($ids['danial_med'], 'Medium Risk');
        $review = $this->makeReferral($ids['danial_high'], 'High Risk', status: 'in_review');
        DB::table('referral_recommendations')->where('recommendation_id', $low)->update(['date_issued' => '2026-12-30']);

        $this->actingAs($this->makeAdmin())->get(route('reports.referrals.index'))->assertOk()
            ->assertSee('Assigned to')
            ->assertViewHas('referrals', fn ($referrals) => $referrals->pluck('recommendation_id')->all() === [$high, $medium, $low, $review]);
    }

    public function test_referral_navigation_preserves_filters_and_page_after_claiming(): void
    {
        $ids = $this->seedScreenings();
        $id = $this->makeReferral($ids['aiman_high']);
        $filters = ['status' => 'pending', 'risk' => 'High Risk', 'assigned' => 'unassigned', 'search' => 'Aiman'];
        $context = $filters + ['page' => 2];
        $detail = ['recommendationId' => $id] + $context;
        $this->actingAs($this->makeAdmin());

        $this->get(route('reports.referrals.index', $filters))->assertOk()
            ->assertSee(route('reports.referrals.show', ['recommendationId' => $id] + $filters))
            ->assertSee(route('reports.referrals.index', ['status' => 'in_review'] + $filters));
        $this->get(route('reports.referrals.show', $detail))->assertOk()
            ->assertSee('Claim & Save')->assertSee(route('reports.referrals.index', $context))
            ->assertSee(route('reports.referrals.update_status', $detail));
        $this->patch(route('reports.referrals.update_status', $detail), ['referral_status' => 'in_review'])
            ->assertRedirect(route('reports.referrals.show', $detail));
        $this->get(route('reports.referrals.show', $detail))->assertOk()
            ->assertSee('Save status')->assertDontSee('Claim & Save')
            ->assertSee(route('reports.referrals.index', $context));
    }

    public function test_pdf_view_contains_required_headings_and_data(): void
    {
        $this->seedScreenings();
        $rows = app(ReportService::class)->highRiskChildren();

        $html = view('reports.pdf.high_risk', [
            'rows' => $rows, 'start' => null, 'end' => null,
            'generatedAt' => now(), 'generatedBy' => 'Admin', 'admin' => (object) ['admin_id' => 'ADM01'],
        ])->render();

        foreach (['Excellent Synergy Resources', 'Autism Early Screening Support System', 'High-Risk Children Report',
            'Report generated', 'Aiman Hakim', 'Assessment #', '012-3456789'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
    }

    public function test_screening_records_search_filter_and_history(): void
    {
        $ids = $this->seedScreenings();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('reports.records'))
            ->assertOk()->assertSee('Aiman Hakim')->assertSee('Sara Lee')->assertSee('Danial Omar');

        $this->actingAs($admin)->get(route('reports.records', ['search' => 'Sara']))
            ->assertOk()->assertSee('Sara Lee')->assertDontSee('Aiman Hakim');

        $this->actingAs($admin)->get(route('reports.records', ['attention' => 1]))
            ->assertOk()->assertSee('Danial Omar')->assertDontSee('Sara Lee');

        $this->actingAs($admin)->get(route('reports.records.child', $ids['danial']))
            ->assertOk()->assertSee('Danial Omar')->assertSee('#'.$ids['danial_med'])->assertSee('#'.$ids['danial_high']);

        $this->actingAs($admin)->get(route('reports.records.child', 9999))->assertNotFound();
    }

    public function test_admin_relationship_queries(): void
    {
        $this->makeParent();
        $this->makeAdmin('admin_one', 'ADM01');
        $this->makeAdmin('admin_two', 'ADM02');
        $mine = $this->makeChild('P001', 'Monitored Kid', 'IC1', 'ADM01');
        $this->makeChild('P001', 'Other Kid', 'IC2', 'ADM02');
        $a = $this->makeAssessment($mine, '2026-12-01', 'High Risk', 10, 'completed', 'ADM01');
        $this->makeReferral($a, 'High Risk', 'ADM01');

        $service = app(ReportService::class);
        $this->assertSame(['Monitored Kid'], $service->childrenMonitoredBy('ADM01')->pluck('c_name')->all());
        $this->assertSame([$a], $service->assessmentsReviewedBy('ADM01')->pluck('assessment_id')->all());
        $this->assertCount(1, $service->referralsFollowedUpBy('ADM01'));
        $this->assertCount(0, $service->referralsFollowedUpBy('ADM02'));
    }

    public function test_referrals_are_listed_with_child_and_screening_details(): void
    {
        $ids = $this->seedScreenings();
        $ref = $this->makeReferral($ids['aiman_high']);
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('reports.referrals.index'))
            ->assertOk()->assertSee('Aiman Hakim')->assertSee('#'.$ref)->assertSee('Pending')->assertSee('Consult a developmental specialist.');

        $this->actingAs($admin)->get(route('reports.referrals.show', $ref))
            ->assertOk()->assertSee('Recommended follow-up action')->assertSee('12/20')->assertSee('Claim & Save');
    }

    public function test_admin_can_update_referral_status_and_takes_ownership(): void
    {
        $ids = $this->seedScreenings();
        $ref = $this->makeReferral($ids['aiman_high']);
        $admin = $this->makeAdmin('admin_one', 'ADM01');

        $this->actingAs($admin)
            ->patch(route('reports.referrals.update_status', $ref), ['referral_status' => 'in_review'])
            ->assertRedirect(route('reports.referrals.show', $ref))
            ->assertSessionHas('success');

        $row = DB::table('referral_recommendations')->where('recommendation_id', $ref)->first();
        $this->assertSame('in_review', $row->referral_status);
        $this->assertSame('ADM01', $row->admin_id);

        $this->actingAs($admin)->patch(route('reports.referrals.update_status', $ref), ['referral_status' => 'completed'])->assertRedirect();
        $this->actingAs($admin)->patch(route('reports.referrals.update_status', $ref), ['referral_status' => 'completed'])->assertRedirect();
        $this->assertSame('completed', DB::table('referral_recommendations')->where('recommendation_id', $ref)->value('referral_status'));
    }

    public function test_invalid_referral_status_is_rejected(): void
    {
        $ids = $this->seedScreenings();
        $ref = $this->makeReferral($ids['aiman_high']);
        $admin = $this->makeAdmin();

        foreach (['closed', 'Pending', '', 'completed; DROP TABLE x'] as $bad) {
            $this->actingAs($admin)
                ->from(route('reports.referrals.show', $ref))
                ->patch(route('reports.referrals.update_status', $ref), ['referral_status' => $bad])
                ->assertSessionHasErrors('referral_status');
        }

        $this->assertSame('pending', DB::table('referral_recommendations')->where('recommendation_id', $ref)->value('referral_status'));
        $this->assertNull(DB::table('referral_recommendations')->where('recommendation_id', $ref)->value('admin_id'));
    }

    public function test_admin_cannot_modify_referral_followed_up_by_another_admin(): void
    {
        $ids = $this->seedScreenings();
        $this->makeAdmin('admin_one', 'ADM01');
        $other = $this->makeAdmin('admin_two', 'ADM02');
        $ref = $this->makeReferral($ids['aiman_high'], 'High Risk', 'ADM01', 'in_review');

        $this->actingAs($other)
            ->patch(route('reports.referrals.update_status', $ref), ['referral_status' => 'completed'])
            ->assertForbidden();

        $row = DB::table('referral_recommendations')->where('recommendation_id', $ref)->first();
        $this->assertSame('in_review', $row->referral_status);
        $this->assertSame('ADM01', $row->admin_id);

        $this->actingAs($other)->get(route('reports.referrals.show', $ref))
            ->assertOk()->assertDontSee('Save status');

        $this->actingAs($other)->patch(route('reports.referrals.update_status', 9999), ['referral_status' => 'completed'])->assertNotFound();
    }

    public function test_referrals_cannot_be_deleted(): void
    {
        $ids = $this->seedScreenings();
        $ref = $this->makeReferral($ids['aiman_high']);

        $this->actingAs($this->makeAdmin())->delete('/reports/referrals/'.$ref)->assertStatus(405);
        $this->assertTrue(DB::table('referral_recommendations')->where('recommendation_id', $ref)->exists());
    }
}
