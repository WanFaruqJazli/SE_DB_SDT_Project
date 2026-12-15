<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFollowUpNotificationRequest;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use App\Models\ScreeningAssessment;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    private function ensureRecipientForUser($user): NotificationRecipient
    {
        return NotificationRecipient::firstOrCreate(
            ['username' => $user->username],
            [
                'r_name'        => $user->u_name ?? $user->username,
                'r_email'       => $user->u_email ?? ($user->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );
    }

    private function getCounts(int $recipientId): array
    {
        $base = Notification::where('recipient_id', $recipientId);

        return [
            'all'       => (clone $base)->count(),
            'unread'    => (clone $base)->where('n_status', 'unread')->count(),
            'reminders' => (clone $base)->whereIn('n_type', Notification::REMINDERS)->count(),
            'results'   => (clone $base)->whereIn('n_type', Notification::RESULTS)->count(),
            'alerts'    => (clone $base)->whereIn('n_type', Notification::ALERTS)->count(),
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->is_admin;
        $recipient = $this->ensureRecipientForUser($user);
        $counts = $this->getCounts($recipient->recipient_id);

        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Notification::where('recipient_id', $recipient->recipient_id);

        match ($filter) {
            'unread'           => $query->where('n_status', 'unread'),
            'reminder'         => $query->whereIn('n_type', Notification::REMINDERS),
            'screening_result' => $query->whereIn('n_type', Notification::RESULTS),
            'alert'            => $query->whereIn('n_type', Notification::ALERTS),
            default            => null,
        };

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
        $recipient = $this->ensureRecipientForUser($request->user());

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
        $isAdmin = $user->is_admin;
        $recipient = $this->ensureRecipientForUser($user);

        $notification = Notification::where('recipient_id', $recipient->recipient_id)
            ->where('notification_id', $id)
            ->firstOrFail();

        if ($notification->n_status === 'unread') {
            $notification->update(['n_status' => 'read']);
        }

        $counts = $this->getCounts($recipient->recipient_id);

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
        $isAdmin = $user->is_admin;
        abort_unless($isAdmin, 403);

        $recipient = $this->ensureRecipientForUser($user);
        $counts = $this->getCounts($recipient->recipient_id);

        $assessments = ScreeningAssessment::with('child.parent.user')
            ->whereIn('risk_level', ['Medium Risk', 'High Risk'])
            ->orderByDesc('assessment_id')
            ->get()
            ->map(fn (ScreeningAssessment $a) => (object) [
                'assessment_id' => $a->assessment_id,
                'u_name'        => $a->child?->parent?->user?->u_name ?? 'Parent',
                'username'      => $a->child?->parent?->username ?? '',
                'c_name'        => $a->child?->c_name ?? 'Child',
                'risk_level'    => $a->risk_level,
            ]);

        return view('notifications.create', compact('assessments', 'counts', 'isAdmin'));
    }

    public function store(StoreFollowUpNotificationRequest $request)
    {
        $data = $request->validated();

        $assessment = ScreeningAssessment::with('child.parent.user')
            ->findOrFail($data['assessment_id']);

        $parentUser = $assessment->child?->parent?->user;
        abort_unless($parentUser, 404);

        $parentRecipient = $this->ensureRecipientForUser($parentUser);

        Notification::create([
            'assessment_id' => $assessment->assessment_id,
            'recipient_id'  => $parentRecipient->recipient_id,
            'n_date'        => now()->toDateString(),
            'n_time'        => now()->toTimeString(),
            'n_status'      => 'unread',
            'n_type'        => 'Screening Follow-up Recommended',
            'n_message'     => $data['message'],
        ]);

        return redirect()->route('notifications.index')->with('success', 'Follow-up notification sent to parent.');
    }
}