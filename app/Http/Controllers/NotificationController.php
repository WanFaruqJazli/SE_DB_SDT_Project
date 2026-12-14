<?php

namespace App\Http\Controllers;

use App\DataAccess\NotificationDA;
use App\Models\Notification;
use App\Models\UserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    private $dataAccess;

    public function __construct(NotificationDA $dataAccess)
    {
        $this->dataAccess = $dataAccess;
    }

    private function account(): UserAccount
    {
        $username = Auth::user()?->username;
        abort_unless($username, 403);
        $account = UserAccount::where('username', $username)->where('u_acc_status', 'active')->first();
        abort_unless($account && in_array($account->u_role, ['parent', 'ngo_admin']), 403);
        return $account;
    }

    private function inbox()
    {
        return $this->dataAccess->retrieveNotifications($this->dataAccess->recipient($this->account())->recipient_id);
    }

    private function dashboardData(): array
    {
        $query = $this->inbox();
        return [
            'total' => (clone $query)->count(),
            'unread' => (clone $query)->where('n_status', 'unread')->count(),
            'reminders' => (clone $query)->whereIn('n_type', Notification::REMINDERS)->count(),
            'highRisk' => (clone $query)->where('n_type', 'High-Risk Case Alert')->count(),
            'isAdmin' => $this->account()->u_role === 'ngo_admin',
        ];
    }

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        if (!in_array($filter, ['all', 'unread', 'reminders', 'results', 'alerts'], true)) {
            $filter = 'all';
        }
        $search = $request->validate(['search' => 'nullable|string|max:100'])['search'] ?? '';
        $query = $this->inbox();
        if ($filter === 'unread') {
            $query->where('n_status', 'unread');
        } elseif ($filter === 'reminders') {
            $query->whereIn('n_type', Notification::REMINDERS);
        } elseif ($filter === 'results') {
            $query->whereIn('n_type', Notification::RESULTS);
        } elseif ($filter === 'alerts') {
            if ($this->account()->u_role === 'ngo_admin') {
                $query->where('n_type', 'High-Risk Case Alert');
            } else {
                $query->whereIn('n_type', Notification::ALERTS);
            }
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('n_type', 'like', '%' . $search . '%')->orWhere('n_message', 'like', '%' . $search . '%');
            });
        }
        $notifications = $query->orderByDesc('n_date')->orderByDesc('n_time')->orderByDesc('notification_id')->paginate(20)->withQueryString();
        // Both roles have their own view, but use the same inbox and database.
        $data = array_merge($this->dashboardData(), compact('notifications', 'filter', 'search'));
        if ($data['isAdmin']) {
            return view('notifications.ngo.index', $data);
        }
        return view('notifications.index', $data);
    }

    // PATCH: opening a notification also marks it as read.
    public function markAsRead($id)
    {
        $notification = $this->inbox()->whereKey($id)->firstOrFail();
        $this->dataAccess->updateNotification($notification, 'read');
        return redirect()->route('notifications.show', $id);
    }

    public function show($id)
    {
        $notification = $this->inbox()->whereKey($id)->firstOrFail();
        $data = array_merge($this->dashboardData(), compact('notification'));
        if ($data['isAdmin']) {
            return view('notifications.ngo.show', $data);
        }
        return view('notifications.show', $data);
    }

    // P004 navigation preview only. Replace this route with the report module later.
    public function reportDashboard(Request $request)
    {
        abort_unless($this->account()->u_role === 'ngo_admin', 403);
        $notification = null;
        $data = $request->validate(['alert' => 'nullable|integer']);
        if (!empty($data['alert'])) {
            // Never allow an NGO admin to open another recipient's alert.
            $notification = $this->inbox()
                ->where('n_type', 'High-Risk Case Alert')
                ->whereKey($data['alert'])->firstOrFail();
        }
        return view('notifications.ngo.report-preview', compact('notification'));
    }

    public function markAllAsRead()
    {
        $this->inbox()->where('n_status', 'unread')->update(['n_status' => 'read']);
        return redirect()->route('notifications.index')->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        $notification = $this->inbox()->whereKey($id)->firstOrFail();
        $this->dataAccess->deleteNotification($notification);
        return redirect()->route('notifications.index')->with('success', 'Notification deleted.');
    }

    // NGO staff may contact parents of children assigned to their own account.
    private function eligibleAssessments()
    {
        $account = $this->account();
        abort_unless($account->u_role === 'ngo_admin', 403);
        return DB::table('screening_assessments as s')
            ->join('child_profiles as c', 'c.child_id', '=', 's.child_id')
            ->join('ngo_admins as a', 'a.admin_id', '=', 'c.admin_id')
            ->join('parents as p', 'p.parent_id', '=', 'c.parent_id')
            ->join('user_accounts as u', 'u.username', '=', 'p.username')
            ->where('a.username', $account->username)
            ->where('u.u_acc_status', 'active')->where('u.u_role', 'parent')
            ->whereNotNull('s.date_completed')
            ->whereIn('s.risk_level', ['Medium Risk', 'High Risk'])
            ->whereNotExists(function ($q) {
                $q->selectRaw('1')->from('screening_assessments as newer')
                    ->whereColumn('newer.child_id', 's.child_id')->whereNotNull('newer.risk_level')
                    ->where(function ($latest) {
                        $latest->whereColumn('newer.date_completed', '>', 's.date_completed')
                            ->orWhere(function ($sameDay) {
                                $sameDay->whereColumn('newer.date_completed', 's.date_completed')
                                    ->whereColumn('newer.assessment_id', '>', 's.assessment_id');
                            });
                    });
            });
    }

    public function create()
    {
        $assessments = $this->eligibleAssessments()->select('s.assessment_id', 's.risk_level', 'c.c_name', 'u.u_name')->orderBy('c.c_name')->get();
        return view('notifications.create', array_merge($this->dashboardData(), compact('assessments')));
    }

    public function store(Request $request)
    {
        abort_unless($this->account()->u_role === 'ngo_admin', 403);
        $data = $request->validate(['assessment_id' => 'required|integer', 'message' => 'required|string|max:2000']);
        $assessment = $this->eligibleAssessments()->where('s.assessment_id', $data['assessment_id'])
            ->select('s.assessment_id', 'p.username', 'c.c_name')->first();
        abort_unless($assessment, 404);
        $parent = UserAccount::findOrFail($assessment->username);
        $this->dataAccess->saveNotification($parent, 'Screening Follow-up Recommended',
            'For ' . $assessment->c_name . ":\n\n" . $data['message'], $assessment->assessment_id);
        return redirect()->route('notifications.index')->with('success', 'Recommendation sent to the selected parent.');
    }
}
