<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    private function isAdminUser($user): bool
    {
        return strtolower((string) ($user->u_role ?? 'parent')) !== 'parent';
    }

    private function ensureRecipientForUser($user): NotificationRecipient
    {
        return NotificationRecipient::firstOrCreate(
            ['username' => $user->username],
            [
                'r_name' => $user->u_name ?? $user->username,
                'r_email' => $user->u_email ?? ($user->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $this->isAdminUser($user);
        $recipient = $this->ensureRecipientForUser($user);

        $baseQuery = Notification::where('recipient_id', $recipient->recipient_id);

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'unread' => (clone $baseQuery)->where('n_status', 'unread')->count(),
            'reminders' => (clone $baseQuery)->whereIn('n_type', Notification::REMINDERS)->count(),
            'results' => (clone $baseQuery)->whereIn('n_type', Notification::RESULTS)->count(),
            'alerts' => (clone $baseQuery)->whereIn('n_type', Notification::ALERTS)->count(),
        ];

        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Notification::where('recipient_id', $recipient->recipient_id);

        if ($filter === 'unread') {
            $query->where('n_status', 'unread');
        } elseif ($filter === 'reminder') {
            $query->whereIn('n_type', Notification::REMINDERS);
        } elseif ($filter === 'screening_result') {
            $query->whereIn('n_type', Notification::RESULTS);
        } elseif ($filter === 'alert') {
            $query->whereIn('n_type', Notification::ALERTS);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('n_type', 'like', '%' . $search . '%')
                  ->orWhere('n_message', 'like', '%' . $search . '%');
            });
        }

        $notifications = $query
            ->orderByDesc('n_date')
            ->orderByDesc('n_time')
            ->orderByDesc('notification_id')
            ->paginate(10)
            ->withQueryString();

        return view('notifications.index', compact('notifications', 'counts', 'filter', 'search', 'isAdmin'));
    }

    public function read(Request $request, $id)
    {
        $user = $request->user();
        $recipient = $this->ensureRecipientForUser($user);

        $notification = Notification::where('recipient_id', $recipient->recipient_id)
            ->where('notification_id', $id)
            ->firstOrFail();

        if ($notification->n_status === 'unread') {
            $notification->update(['n_status' => 'read']);
        }

        return redirect()->route('notifications.show', $notification->notification_id);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $isAdmin = $this->isAdminUser($user);
        $recipient = $this->ensureRecipientForUser($user);

        $notification = Notification::where('recipient_id', $recipient->recipient_id)
            ->where('notification_id', $id)
            ->firstOrFail();

        if ($notification->n_status === 'unread') {
            $notification->update(['n_status' => 'read']);
        }

        $counts = [
            'all' => Notification::where('recipient_id', $recipient->recipient_id)->count(),
            'unread' => Notification::where('recipient_id', $recipient->recipient_id)->where('n_status', 'unread')->count(),
            'reminders' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::REMINDERS)->count(),
            'results' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::RESULTS)->count(),
            'alerts' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::ALERTS)->count(),
        ];

        return view('notifications.show', compact('notification', 'counts', 'isAdmin'));
    }

    public function markAllRead(Request $request)
    {
        $recipient = $this->ensureRecipientForUser($request->user());

        Notification::where('recipient_id', $recipient->recipient_id)
            ->where('n_status', 'unread')
            ->update(['n_status' => 'read']);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(Request $request, $id)
    {
        $recipient = $this->ensureRecipientForUser($request->user());

        $notification = Notification::where('recipient_id', $recipient->recipient_id)
            ->where('notification_id', $id)
            ->firstOrFail();

        $notification->delete();

        return redirect()->route('notifications.index')->with('success', 'Notification deleted.');
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $isAdmin = $this->isAdminUser($user);
        abort_unless($isAdmin, 403);

        $recipient = $this->ensureRecipientForUser($user);
        $counts = [
            'all' => Notification::where('recipient_id', $recipient->recipient_id)->count(),
            'unread' => Notification::where('recipient_id', $recipient->recipient_id)->where('n_status', 'unread')->count(),
            'reminders' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::REMINDERS)->count(),
            'results' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::RESULTS)->count(),
            'alerts' => Notification::where('recipient_id', $recipient->recipient_id)->whereIn('n_type', Notification::ALERTS)->count(),
        ];

        $childNameCol = Schema::hasColumn('child_profiles', 'full_name')
            ? 'child_profiles.full_name as c_name'
            : (Schema::hasColumn('child_profiles', 'c_name') ? 'child_profiles.c_name' : 'child_profiles.child_name as c_name');

        $riskCol = Schema::hasColumn('screening_assessments', 'risk_level')
            ? 'screening_assessments.risk_level'
            : 'screening_assessments.riskLevel as risk_level';

        $assessments = DB::table('screening_assessments')
            ->join('child_profiles', 'screening_assessments.child_id', '=', 'child_profiles.child_id')
            ->join('parents', 'child_profiles.parent_id', '=', 'parents.parent_id')
            ->join('user_accounts', 'parents.username', '=', 'user_accounts.username')
            ->whereIn(
                Schema::hasColumn('screening_assessments', 'risk_level') ? 'screening_assessments.risk_level' : 'screening_assessments.riskLevel',
                ['Medium Risk', 'High Risk', 'medium', 'high']
            )
            ->select(
                'screening_assessments.assessment_id',
                'user_accounts.u_name',
                'user_accounts.username',
                $childNameCol,
                $riskCol
            )
            ->orderByDesc('screening_assessments.assessment_id')
            ->get();

        return view('notifications.create', compact('assessments', 'counts', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($this->isAdminUser($user), 403);

        $data = $request->validate([
            'assessment_id' => ['required', 'integer'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $record = DB::table('screening_assessments')
            ->join('child_profiles', 'screening_assessments.child_id', '=', 'child_profiles.child_id')
            ->join('parents', 'child_profiles.parent_id', '=', 'parents.parent_id')
            ->join('user_accounts', 'parents.username', '=', 'user_accounts.username')
            ->where('screening_assessments.assessment_id', $data['assessment_id'])
            ->select('user_accounts.username', 'user_accounts.u_name', 'user_accounts.u_email')
            ->first();

        abort_unless($record, 404);

        $parentRecipient = NotificationRecipient::firstOrCreate(
            ['username' => $record->username],
            [
                'r_name' => $record->u_name ?? $record->username,
                'r_email' => $record->u_email ?? ($record->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );

        Notification::create([
            'assessment_id' => $data['assessment_id'],
            'recipient_id' => $parentRecipient->recipient_id,
            'n_date' => now()->toDateString(),
            'n_time' => now()->toTimeString(),
            'n_status' => 'unread',
            'n_type' => 'Screening Follow-up Recommended',
            'n_message' => $data['message'],
        ]);

        return redirect()->route('notifications.index')->with('success', 'Follow-up notification sent to parent.');
    }
}