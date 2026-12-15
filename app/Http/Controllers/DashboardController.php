<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\ReferralRecommendation;
use App\Models\ScreeningAssessment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isParent = ($user->u_role ?? 'parent') === 'parent';

        if ($isParent) {
            $parentId = $user->parentProfile?->parent_id;
            $children = ChildProfile::where('parent_id', $parentId)->get();
            $assessmentCount = ScreeningAssessment::whereIn('child_id', $children->pluck('child_id'))->count();

            return view('dashboard', compact('user', 'isParent', 'children', 'assessmentCount'));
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