<?php

namespace App\Http\Controllers;

use App\Models\NGOAdmin;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReferralFollowUpController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    private function currentAdmin(): NGOAdmin
    {
        $admin = NGOAdmin::where('username', Auth::user()->username)->first();
        abort_unless($admin, 403, 'No NGO administrator profile is linked to this account.');

        return $admin;
    }

    /** @return array<string, string> */
    private function listContext(Request $request): array
    {
        return array_filter(
            Arr::only($request->query(), ['search', 'status', 'risk', 'assigned', 'page']),
            fn ($value) => is_string($value) && $value !== '',
        );
    }

    public function index(Request $request)
    {
        $admin = $this->currentAdmin();

        $filters = $request->validate([
            'status' => ['nullable', Rule::in(ReportService::REFERRAL_STATUSES)],
            'risk' => ['nullable', 'string', 'max:50'],
            'assigned' => ['nullable', Rule::in(['mine', 'unassigned'])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $referrals = $this->reports->referrals($filters, $admin->admin_id);
        $statusCounts = $this->reports->referralStatusCounts();
        $listContext = array_filter($filters, fn ($value) => filled($value));
        if ($referrals->currentPage() > 1) {
            $listContext['page'] = $referrals->currentPage();
        }

        return view('reports.referrals.index', compact('admin', 'referrals', 'statusCounts', 'filters', 'listContext'));
    }

    public function show(Request $request, int $recommendationId)
    {
        $admin = $this->currentAdmin();

        $referral = $this->reports->referral($recommendationId);
        abort_unless($referral, 404);

        $canUpdate = $this->reports->canUpdateReferral($referral, $admin->admin_id);
        $history = $this->reports->screeningHistory((int) $referral->child_id);
        $followUpHistory = $this->reports->referralHistory($recommendationId);
        $listContext = $this->listContext($request);

        return view('reports.referrals.show', compact('admin', 'referral', 'canUpdate', 'history', 'followUpHistory', 'listContext'));
    }

    public function updateStatus(Request $request, int $recommendationId)
    {
        $admin = $this->currentAdmin();

        $referral = $this->reports->referral($recommendationId);
        abort_unless($referral, 404);

        abort_unless(
            $this->reports->canUpdateReferral($referral, $admin->admin_id),
            403,
            'This referral is being followed up by another administrator.'
        );

        $validated = $request->validate([
            'referral_status' => ['required', Rule::in(ReportService::REFERRAL_STATUSES)],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $this->reports->updateReferralStatus(
            $recommendationId, $validated['referral_status'], $admin->admin_id, $validated['remarks'] ?? null,
        );
        abort_unless($updated, 403, 'This referral is being followed up by another administrator.');

        return redirect()
            ->route('reports.referrals.show', ['recommendationId' => $recommendationId] + $this->listContext($request))
            ->with('success', 'Referral status updated to "'.str_replace('_', ' ', $validated['referral_status']).'".');
    }
}
