<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\NotificationRecipient;
use App\Models\ReferralRecommendation;
use App\Models\ScreeningAssessment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isParent = ($user->u_role ?? 'parent') === 'parent';

        if ($isParent) {
            $parentId = $user->parentProfile?->parent_id;

            $children = ChildProfile::where('parent_id', $parentId)
                ->with(['assessments' => fn ($q) => $q->orderByDesc('assessment_id')])
                ->get();

            $childIds = $children->pluck('child_id');

            $completedCount = ScreeningAssessment::whereIn('child_id', $childIds)
                ->where('assessment_status', 'completed')
                ->count();

            $draftCount = ScreeningAssessment::whereIn('child_id', $childIds)
                ->where('assessment_status', 'in_progress')
                ->count();

            $pendingFollowUps = ReferralRecommendation::whereHas('assessment', fn ($q) => $q->whereIn('child_id', $childIds))
                ->where('referral_status', 'pending')
                ->count();

            $recentAssessments = ScreeningAssessment::with('child')
                ->whereIn('child_id', $childIds)
                ->orderByDesc('assessment_id')
                ->take(5)
                ->get();

            $recipient = NotificationRecipient::where('username', $user->username)->first();
            $recentNotifications = $recipient
                ? $recipient->notifications()->orderByDesc('n_date')->orderByDesc('n_time')->take(3)->get()
                : collect();

            return view('dashboard', compact(
                'user',
                'isParent',
                'children',
                'completedCount',
                'draftCount',
                'pendingFollowUps',
                'recentAssessments',
                'recentNotifications'
            ));
        }

        $totalChildren = ChildProfile::count();
        $totalScreenings = ScreeningAssessment::where('assessment_status', 'completed')->count();
        $highRiskCount = ScreeningAssessment::where('assessment_status', 'completed')
            ->where('risk_level', 'High Risk')
            ->count();
        $pendingReferrals = ReferralRecommendation::where('referral_status', 'pending')->count();

        return view('dashboard', compact(
            'user',
            'isParent',
            'totalChildren',
            'totalScreenings',
            'highRiskCount',
            'pendingReferrals'
        ));
    }
}