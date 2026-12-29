<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public const STATUS_COMPLETED = 'completed';

    public const RISK_LEVELS = ['Low Risk', 'Medium Risk', 'High Risk'];

    public const REFERRAL_STATUSES = ['pending', 'in_review', 'completed'];

    protected function completedAssessments(?string $start = null, ?string $end = null): Builder
    {
        return DB::table('screening_assessments as sa')
            ->where('sa.assessment_status', self::STATUS_COMPLETED)
            ->when($start, fn (Builder $q) => $q->whereDate('sa.date_completed', '>=', $start))
            ->when($end, fn (Builder $q) => $q->whereDate('sa.date_completed', '<=', $end));
    }

    public function dashboardStatistics(?string $start = null, ?string $end = null): array
    {
        $counts = $this->completedAssessments($start, $end)
            ->select('sa.risk_level', DB::raw('COUNT(*) as total'))
            ->groupBy('sa.risk_level')
            ->pluck('total', 'risk_level');

        $total = (int) $this->completedAssessments($start, $end)->count();

        $distribution = [];
        foreach (self::RISK_LEVELS as $level) {
            $count = (int) ($counts[$level] ?? 0);
            $distribution[$level] = [
                'count' => $count,
                'percent' => $total > 0 ? round($count / $total * 100, 1) : 0.0,
            ];
        }

        return [
            'total' => $total,
            'low' => $distribution['Low Risk']['count'],
            'medium' => $distribution['Medium Risk']['count'],
            'high' => $distribution['High Risk']['count'],
            'distribution' => $distribution,
        ];
    }

    public function completedAssessmentsInRange(?string $start, ?string $end, int $limit = 10): Collection
    {
        return $this->completedAssessments($start, $end)
            ->join('child_profiles as c', 'c.child_id', '=', 'sa.child_id')
            ->select('sa.assessment_id', 'sa.child_id', 'c.c_name', 'sa.date_completed', 'sa.total_score', 'sa.risk_level')
            ->orderByDesc('sa.date_completed')
            ->orderByDesc('sa.assessment_id')
            ->limit($limit)
            ->get();
    }

    public function assessmentsForExport(?string $start, ?string $end, ?int $childId = null, ?int $assessmentId = null): Collection
    {
        return $this->completedAssessments($start, $end)
            ->join('child_profiles as c', 'c.child_id', '=', 'sa.child_id')
            ->leftJoin('referral_recommendations as r', 'r.assessment_id', '=', 'sa.assessment_id')
            ->when($childId, fn (Builder $query) => $query->where('sa.child_id', $childId))
            ->when($assessmentId, fn (Builder $query) => $query->where('sa.assessment_id', $assessmentId))
            ->orderByDesc('sa.date_completed')
            ->orderByDesc('sa.assessment_id')
            ->get([
                'sa.assessment_id', 'c.c_name', 'sa.date_completed', 'sa.total_score', 'sa.risk_level',
                'r.recommendation_id', 'r.referral_status', 'r.date_issued', 'r.follow_up_action',
            ]);
    }

    public function highRiskChildren(?string $start = null, ?string $end = null): Collection
    {
        return $this->completedAssessments($start, $end)
            ->where('sa.risk_level', 'High Risk')
            ->join('child_profiles as c', 'c.child_id', '=', 'sa.child_id')
            ->join('parents as p', 'p.parent_id', '=', 'c.parent_id')
            ->leftJoin('user_accounts as u', 'u.username', '=', 'p.username')
            ->select([
                'sa.assessment_id', 'sa.date_completed', 'sa.total_score', 'sa.risk_level', 'sa.assessment_status',
                'c.child_id', 'c.c_name', 'c.date_of_birth', 'c.ic_num', 'c.gender', 'c.medical_history',
                'p.parent_id', 'p.contact_no', 'p.address', 'p.relationship_to_child',
                'u.username', 'u.u_name', 'u.u_email',
            ])
            ->orderByDesc('sa.date_completed')
            ->orderByDesc('sa.assessment_id')
            ->get()
            ->map(function ($row) {
                $row->age = $this->ageLabel($row->date_of_birth);

                return $row;
            });
    }

    public function ageLabel(?string $dateOfBirth): string
    {
        if (! $dateOfBirth) {
            return '-';
        }

        $dob = Carbon::parse($dateOfBirth);
        $months = (int) $dob->diffInMonths(now());

        if ($months < 24) {
            return $months.' month'.($months === 1 ? '' : 's');
        }

        $years = intdiv($months, 12);
        $rest = $months % 12;

        return $years.' yr'.($rest ? ' '.$rest.' mo' : '');
    }

    public function childScreeningSummary(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $latestIds = DB::table('screening_assessments')
            ->where('assessment_status', self::STATUS_COMPLETED)
            ->groupBy('child_id')
            ->select('child_id', DB::raw('MAX(assessment_id) as latest_id'), DB::raw('COUNT(*) as screenings'));

        $query = DB::table('child_profiles as c')
            ->join('parents as p', 'p.parent_id', '=', 'c.parent_id')
            ->leftJoinSub($latestIds, 'l', 'l.child_id', '=', 'c.child_id')
            ->leftJoin('screening_assessments as sa', 'sa.assessment_id', '=', 'l.latest_id')
            ->select([
                'c.child_id', 'c.c_name', 'c.date_of_birth', 'c.gender', 'c.ic_num', 'c.admin_id',
                'p.parent_id', 'p.contact_no',
                DB::raw('COALESCE(l.screenings, 0) as screenings'),
                'sa.assessment_id as latest_assessment_id',
                'sa.date_completed as latest_date',
                'sa.total_score as latest_score',
                'sa.risk_level as latest_risk',
            ]);

        if (! empty($filters['search'])) {
            $term = '%'.trim($filters['search']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('c.c_name', 'like', $term)
                    ->orWhere('c.ic_num', 'like', $term)
                    ->orWhere('p.parent_id', 'like', $term);
            });
        }

        if (! empty($filters['risk'])) {
            $query->where('sa.risk_level', $filters['risk']);
        }

        if (! empty($filters['attention'])) {
            $query->whereIn('sa.risk_level', ['Medium Risk', 'High Risk']);
        }

        if (! empty($filters['monitored_by'])) {
            $query->where('c.admin_id', $filters['monitored_by']);
        }

        return $query
            ->orderByRaw("CASE sa.risk_level WHEN 'High Risk' THEN 0 WHEN 'Medium Risk' THEN 1 WHEN 'Low Risk' THEN 2 ELSE 3 END")
            ->orderBy('c.c_name')
            ->paginate($perPage)
            ->withQueryString()
            ->through(function ($row) {
                $row->age = $this->ageLabel($row->date_of_birth);
                $row->needs_attention = in_array($row->latest_risk, ['Medium Risk', 'High Risk'], true);

                return $row;
            });
    }

    public function childWithParent(int $childId): ?object
    {
        $child = DB::table('child_profiles as c')
            ->join('parents as p', 'p.parent_id', '=', 'c.parent_id')
            ->leftJoin('user_accounts as u', 'u.username', '=', 'p.username')
            ->where('c.child_id', $childId)
            ->select('c.*', 'p.contact_no', 'p.address', 'p.relationship_to_child', 'u.u_name', 'u.u_email')
            ->first();

        if ($child) {
            $child->age = $this->ageLabel($child->date_of_birth);
        }

        return $child;
    }

    public function screeningHistory(int $childId): Collection
    {
        return DB::table('screening_assessments as sa')
            ->leftJoin('referral_recommendations as r', 'r.assessment_id', '=', 'sa.assessment_id')
            ->where('sa.child_id', $childId)
            ->select([
                'sa.assessment_id', 'sa.date_completed', 'sa.total_score', 'sa.risk_level', 'sa.assessment_status', 'sa.admin_id',
                'r.recommendation_id', 'r.referral_status',
            ])
            ->orderByDesc('sa.date_completed')
            ->orderByDesc('sa.assessment_id')
            ->get();
    }

    public function assessmentsReviewedBy(string $adminId): Collection
    {
        return DB::table('screening_assessments as sa')
            ->join('child_profiles as c', 'c.child_id', '=', 'sa.child_id')
            ->where('sa.admin_id', $adminId)
            ->select('sa.assessment_id', 'sa.date_completed', 'sa.total_score', 'sa.risk_level', 'sa.assessment_status', 'c.child_id', 'c.c_name')
            ->orderByDesc('sa.date_completed')
            ->get();
    }

    public function childrenMonitoredBy(string $adminId): Collection
    {
        return DB::table('child_profiles')
            ->where('admin_id', $adminId)
            ->orderBy('c_name')
            ->get();
    }

    protected function referralQuery(): Builder
    {
        return DB::table('referral_recommendations as r')
            ->join('screening_assessments as sa', 'sa.assessment_id', '=', 'r.assessment_id')
            ->join('child_profiles as c', 'c.child_id', '=', 'sa.child_id')
            ->join('parents as p', 'p.parent_id', '=', 'c.parent_id')
            ->leftJoin('ngo_admins as a', 'a.admin_id', '=', 'r.admin_id')
            ->leftJoin('user_accounts as au', 'au.username', '=', 'a.username')
            ->select([
                'r.recommendation_id', 'r.assessment_id', 'r.admin_id', 'r.risk_category', 'r.follow_up_action',
                'r.referral_status', 'r.date_issued',
                'sa.date_completed', 'sa.total_score', 'sa.risk_level', 'sa.assessment_status',
                'c.child_id', 'c.c_name', 'c.date_of_birth', 'c.gender', 'c.ic_num',
                'p.parent_id', 'p.contact_no', 'p.relationship_to_child',
                'au.u_name as admin_name',
            ]);
    }

    public function referrals(array $filters, ?string $currentAdminId, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->referralQuery();

        if (! empty($filters['status'])) {
            $query->where('r.referral_status', $filters['status']);
        }
        if (! empty($filters['risk'])) {
            $query->where('r.risk_category', $filters['risk']);
        }
        if (($filters['assigned'] ?? null) === 'mine') {
            $query->where('r.admin_id', $currentAdminId);
        } elseif (($filters['assigned'] ?? null) === 'unassigned') {
            $query->whereNull('r.admin_id');
        }
        if (! empty($filters['search'])) {
            $term = '%'.trim($filters['search']).'%';
            $query->where(fn (Builder $q) => $q->where('c.c_name', 'like', $term)->orWhere('c.ic_num', 'like', $term));
        }

        return $query
            ->orderByRaw("CASE r.referral_status WHEN 'pending' THEN 0 WHEN 'in_review' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE r.risk_category WHEN 'High Risk' THEN 0 WHEN 'Medium Risk' THEN 1 WHEN 'Low Risk' THEN 2 ELSE 3 END")
            ->orderByDesc('r.date_issued')
            ->orderByDesc('r.recommendation_id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function referralsFollowedUpBy(string $adminId): Collection
    {
        return $this->referralQuery()->where('r.admin_id', $adminId)->orderByDesc('r.date_issued')->get();
    }

    public function referral(int $recommendationId): ?object
    {
        $row = $this->referralQuery()->where('r.recommendation_id', $recommendationId)->first();

        if ($row) {
            $row->age = $this->ageLabel($row->date_of_birth);
        }

        return $row;
    }

    public function referralStatusCounts(): array
    {
        $counts = DB::table('referral_recommendations')
            ->select('referral_status', DB::raw('COUNT(*) as total'))
            ->groupBy('referral_status')
            ->pluck('total', 'referral_status');

        return collect(self::REFERRAL_STATUSES)
            ->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)])
            ->all();
    }

    public function canUpdateReferral(object $referral, string $adminId): bool
    {
        return $referral->admin_id === null || $referral->admin_id === $adminId;
    }

    public function referralHistory(int $recommendationId): Collection
    {
        return $this->referralHistoryForExport([$recommendationId])->get($recommendationId, collect());
    }

    /** @param list<int> $recommendationIds */
    public function referralHistoryForExport(array $recommendationIds): Collection
    {
        return DB::table('referral_follow_up_histories as h')
            ->join('user_accounts as u', 'u.username', '=', 'h.username')
            ->whereIntegerInRaw('h.recommendation_id', $recommendationIds)
            ->orderByDesc('h.history_id')
            ->get(['h.*', 'u.u_name as actor_name'])
            ->groupBy('recommendation_id');
    }

    public function updateReferralStatus(int $recommendationId, string $status, string $adminId, ?string $remarks = null): bool
    {
        return DB::transaction(function () use ($recommendationId, $status, $adminId, $remarks) {
            $referral = DB::table('referral_recommendations')->where('recommendation_id', $recommendationId);
            $current = (clone $referral)->lockForUpdate()->first();

            if (! $current || ! $this->canUpdateReferral($current, $adminId)) {
                return false;
            }

            $referral->update(['referral_status' => $status, 'admin_id' => $adminId]);

            if ($status !== $current->referral_status || filled($remarks)) {
                DB::table('referral_follow_up_histories')->insert([
                    'recommendation_id' => $recommendationId,
                    'username' => DB::table('ngo_admins')->where('admin_id', $adminId)->value('username'),
                    'previous_status' => $current->referral_status,
                    'new_status' => $status,
                    'remarks' => $remarks,
                    'updated_at' => now(),
                ]);
            }

            return true;
        });
    }
}
