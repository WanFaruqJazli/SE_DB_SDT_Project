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

class NotificationController extends Controller
{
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
        abort_unless($request->user()->is_admin, 403);
        $assessment = $request->filled('assessment') ? ScreeningAssessment::with('child')->findOrFail($request->query('assessment')) : null;
        $parents = User::where('is_admin', false)->orderBy('name')->get();
        return view('notifications.create', compact('parents', 'assessment'));
    }

    public function store(StoreNotificationRequest $request, NotificationWriter $writer)
    {
        $data = $request->validated();
        $assessment = isset($data['assessment_id']) ? ScreeningAssessment::with('child')->findOrFail($data['assessment_id']) : null;
        if ($assessment && $assessment->child->user_id !== (int) $data['user_id']) {
            throw ValidationException::withMessages(['user_id' => 'Select the parent who owns this assessment.']);
        }
        $writer->save([
            'sender_id' => $request->user()->id,
            'screening_assessment_id' => $assessment?->id,
            'type' => 'follow_up', 'title' => $data['title'], 'message' => $data['message'],
        ], [(int) $data['user_id']]);
        return to_route('notifications.index')->with('status', 'Follow-up notification sent to the selected parent.');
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
