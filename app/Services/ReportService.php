<?php

namespace App\Services;

use App\Models\ChildProfile;
use App\Models\ReferralRecommendation;
use App\Models\ScreeningAssessment;
use Carbon\Carbon;

class ReportService
{
    /**
     * Resolve reusable start and end dates for long-term reporting filters.
     *
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    public function resolveDateRange(?string $period, ?string $from = null, ?string $to = null): array
    {
        $now = Carbon::now();

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'this_week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'this_month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'last_month' => [
                $now->copy()->subMonthNoOverflow()->startOfMonth(),
                $now->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            'last_3_months' => [$now->copy()->subMonths(3)->startOfDay(), $now->copy()->endOfDay()],
            'this_year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'custom' => [
                $from ? Carbon::parse($from)->startOfDay() : null,
                $to ? Carbon::parse($to)->endOfDay() : null,
            ],
            default => [null, null], // 'all' or empty
        };
    }

    public function getDashboardData(?string $period = 'all', ?string $from = null, ?string $to = null): array
    {
        [$startDate, $endDate] = $this->resolveDateRange($period, $from, $to);

        $assessmentsQuery = ScreeningAssessment::query()
            ->where('assessment_status', 'completed')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_completed', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]));

        $completedCount = (clone $assessmentsQuery)->count();
        $highRiskCount = (clone $assessmentsQuery)->where('risk_level', 'High Risk')->count();
        $mediumRiskCount = (clone $assessmentsQuery)->where('risk_level', 'Medium Risk')->count();
        $lowRiskCount = (clone $assessmentsQuery)->where('risk_level', 'Low Risk')->count();

        $pct = fn (int $count): float => $completedCount > 0
            ? round(($count / $completedCount) * 100, 1)
            : 0.0;

        $recent = (clone $assessmentsQuery)
            ->with(['child'])
            ->orderByDesc('date_completed')
            ->limit(10)
            ->get();

        $referralBaseQuery = ReferralRecommendation::query()
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_issued', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]));

        $pendingReferrals = (clone $referralBaseQuery)->where('referral_status', 'pending')->count();
        $inProgressReferrals = (clone $referralBaseQuery)->where('referral_status', 'in_progress')->count();
        $completedReferrals = (clone $referralBaseQuery)->where('referral_status', 'completed')->count();

        $referralCounts = [
            'pending'     => $pendingReferrals,
            'in_progress' => $inProgressReferrals,
            'completed'   => $completedReferrals,
        ];

        return [
            'stats' => [
                'total'        => $completedCount,
                'low'          => $lowRiskCount,
                'medium'       => $mediumRiskCount,
                'high'         => $highRiskCount,
                'distribution' => [
                    'Low Risk'    => ['count' => $lowRiskCount, 'percent' => $pct($lowRiskCount)],
                    'Medium Risk' => ['count' => $mediumRiskCount, 'percent' => $pct($mediumRiskCount)],
                    'High Risk'   => ['count' => $highRiskCount, 'percent' => $pct($highRiskCount)],
                ],
            ],
            'referralCounts'   => $referralCounts,
            'recent'           => $recent,
            'start'            => $startDate?->toDateString(),
            'end'              => $endDate?->toDateString(),
            'totalChildren'    => ChildProfile::count(),
            'completedCount'   => $completedCount,
            'highRiskCount'    => $highRiskCount,
            'mediumRiskCount'  => $mediumRiskCount,
            'lowRiskCount'     => $lowRiskCount,
            'pendingReferrals' => $pendingReferrals,
            'startDate'        => $startDate?->toDateString(),
            'endDate'          => $endDate?->toDateString(),
            'period'           => $period ?? 'all',
        ];
    }

    public function getScreeningRecords(?string $period = 'all', ?string $from = null, ?string $to = null, ?string $riskLevel = null)
    {
        [$startDate, $endDate] = $this->resolveDateRange($period, $from, $to);

        return ScreeningAssessment::with(['child', 'referralRecommendation'])
            ->where('assessment_status', 'completed')
            ->when($riskLevel, fn ($q) => $q->where('risk_level', $riskLevel))
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_completed', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]))
            ->orderByDesc('date_completed')
            ->paginate(15)
            ->withQueryString();
    }

    public function getHighRiskCases(?string $period = 'all', ?string $from = null, ?string $to = null)
    {
        [$startDate, $endDate] = $this->resolveDateRange($period, $from, $to);

        return ScreeningAssessment::with(['child', 'referralRecommendation'])
            ->where('assessment_status', 'completed')
            ->where('risk_level', 'High Risk')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_completed', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]))
            ->orderByDesc('date_completed')
            ->get();
    }
}