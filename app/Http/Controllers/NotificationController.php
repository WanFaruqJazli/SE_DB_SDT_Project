<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\NotificationRecipient;
use App\Models\ScreeningAssessment;
use App\Models\User;
use App\Services\NotificationWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    private function eligibleAssessments(Request $request)
    {
        $latest = DB::table('screening_assessments')
            ->where('assessment_status', 'completed')
            ->groupBy('child_id')
            ->selectRaw('child_id, MAX(assessment_id) as latest_id');

        return DB::table('screening_assessments as sa')
            ->joinSub($latest, 'latest', function ($join) {
                $join->on('sa.assessment_id', '=', 'latest.latest_id');
            })
            ->join('child_profiles as c', 'sa.child_id', '=', 'c.child_id')
            ->join('parents as p', 'c.parent_id', '=', 'p.parent_id')
            ->join('user_accounts as u', 'p.username', '=', 'u.username')
            ->join('ngo_admins as a', 'c.admin_id', '=', 'a.admin_id')
            ->where('a.username', $request->user()->username)
            ->where('u.u_role', 'parent')
            ->whereIn('sa.risk_level', ['Medium Risk', 'High Risk'])
            ->select(
                'sa.assessment_id',
                'sa.risk_level',
                'c.c_name',
                'u.username',
                'u.u_name',
                'u.u_email'
            )
            ->orderBy('c.c_name');
    }
    public function index(Request $request)
    {
        $user = $request->user();
        $inbox = $user->notificationRecipients()->whereNull('archived_at');
        $counts = [
            'all' => (clone $inbox)->count(),
            'unread' => (clone $inbox)->whereNull('read_at')->count(),
            'reminders' => (clone $inbox)->whereHas('notification', fn ($q) => $q->where('type', 'reminder'))->count(),
            'alerts' => (clone $inbox)->whereHas('notification', fn ($q) => $q->where('type', 'alert'))->count(),
        ];
        $filter = $request->query('filter', 'all');
        if (! in_array($filter, ['all','unread','reminder','screening_result','alert','follow_up','history'], true)) {
            $filter = 'all';
        }
        $search = trim((string) $request->query('q', ''));
        $query = $user->notificationRecipients()->with('notification');
        if ($filter === 'history') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }
        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif (in_array($filter, ['reminder','screening_result','alert','follow_up'], true)) {
            $query->whereHas('notification', fn ($q) => $q->where('type', $filter));
        }
        if ($search !== '') {
            $query->whereHas('notification', fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('message', 'like', '%'.$search.'%'));
        }
        $recipients = $query->latest('id')->paginate(10)->withQueryString();
        return view('notifications.index', compact('recipients', 'counts', 'filter', 'search'));
    }

    public function show(NotificationRecipient $recipient)
    {
        Gate::authorize('view', $recipient);
        return view('notifications.show', ['recipient' => $recipient->load('notification.assessment.child.parent', 'notification.sender')]);
    }

    public function update(UpdateNotificationRequest $request, NotificationRecipient $recipient)
    {
        switch ($request->validated('action')) {
            case 'read': $recipient->update(['read_at' => now()]); break;
            case 'unread': $recipient->update(['read_at' => null]); break;
            case 'archive': $recipient->update(['archived_at' => now()]); break;
            case 'restore': $recipient->update(['archived_at' => null]); break;
        }
        return back()->with('status', 'Notification updated.');
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notificationRecipients()->whereNull('archived_at')->whereNull('read_at')->update(['read_at' => now()]);
        return back()->with('status', 'All inbox notifications marked as read.');
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->u_role === 'ngo_admin', 403);

        $assessments = $this->eligibleAssessments($request)->get();

        return view('notifications.create', compact('assessments'));
    }

    public function store(StoreNotificationRequest $request)
    {
        $data = $request->validated();

        $assessment = $this->eligibleAssessments($request)
            ->where('sa.assessment_id', $data['assessment_id'])
            ->first();

        if (!$assessment) {
            throw ValidationException::withMessages([
                'assessment_id' => 'The selected assessment is not eligible.'
            ]);
        }

        DB::transaction(function () use ($assessment, $data) {

            $now = now();

            DB::table('notification_recipients')->updateOrInsert(
                ['username' => $assessment->username],
                [
                    'r_name' => $assessment->u_name,
                    'r_email' => $assessment->u_email,
                    'date_received' => $now->toDateString(),
                    'time_received' => $now->toTimeString(),
                ]
            );

            $recipientId = DB::table('notification_recipients')
                ->where('username', $assessment->username)
                ->value('recipient_id');

            DB::table('notifications')->insert([
                'assessment_id' => $assessment->assessment_id,
                'recipient_id' => $recipientId,
                'n_date' => $now->toDateString(),
                'n_time' => $now->toTimeString(),
                'n_status' => 'unread',
                'n_type' => 'Screening Follow-up Recommended',
                'n_message' => $data['message'],
            ]);
        });

        return redirect()
            ->route('notifications.create')
            ->with('success', 'Recommendation sent successfully.');
}

    public function sent(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);
        $sent = \App\Models\Notification::where('sender_id', $request->user()->id)->with('recipients.user')->latest('id')->paginate(10);
        return view('notifications.sent', compact('sent'));
    }

    public function preferences(Request $request)
    {
        abort_if($request->user()->is_admin, 403);
        $data = $request->validate(['reminders_enabled' => ['required', 'boolean']]);
        $request->user()->forceFill($data)->save();
        return back()->with('status', 'Reminder preference saved.');
    }
}
