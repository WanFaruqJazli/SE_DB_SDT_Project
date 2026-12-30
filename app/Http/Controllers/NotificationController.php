<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificationRequest;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected function ensureRecipientForUser($user): NotificationRecipient
    {
        $displayName = $user->u_name ?? $user->username;

        return NotificationRecipient::firstOrCreate(
            ['username' => $user->username],
            [
                'r_name'        => $displayName,
                'r_email'       => $user->u_email ?? ($user->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );
    }

    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $recipient = $this->ensureRecipientForUser($user);

        $query = $recipient->notifications();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('n_message', 'like', "%{$search}%")
                    ->orWhere('n_type', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['unread', 'read'], true)) {
                $query->where('n_status', $status);
            }
        }

        if ($type = $request->query('type')) {
            $query->where('n_type', $type);
        }

        $period = $request->query('period', 'all');
        $now = Carbon::now();

        match ($period) {
            'this_month'    => $query->whereBetween('n_date', [
                $now->copy()->startOfMonth()->toDateString(),
                $now->copy()->endOfMonth()->toDateString(),
            ]),
            'last_month'    => $query->whereBetween('n_date', [
                $now->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(),
                $now->copy()->subMonthNoOverflow()->endOfMonth()->toDateString(),
            ]),
            'last_3_months' => $query->whereDate('n_date', '>=', $now->copy()->subMonths(3)->toDateString()),
            'this_year'     => $query->whereYear('n_date', $now->year),
            default         => null,
        };

        $notifications = $query
            ->orderByDesc('n_date')
            ->orderByDesc('n_time')
            ->paginate(10)
            ->withQueryString();

        $unreadCount = $recipient->notifications()->where('n_status', 'unread')->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'recipient'));
    }

    public function create()
    {
        $recipients = NotificationRecipient::orderBy('r_name')->get();

        return view('notifications.create', compact('recipients'));
    }

    public function store(StoreNotificationRequest $request)
    {
        $data = $request->validated();

        Notification::create([
            'recipient_id' => $data['recipient_id'],
            'n_type'       => $data['n_type'],
            'n_message'    => $data['n_message'],
            'n_status'     => 'unread',
            'n_date'       => now()->toDateString(),
            'n_time'       => now()->toTimeString(),
        ]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification sent successfully.');
    }

    public function show($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $recipient = $this->ensureRecipientForUser($user);

        $notification = $recipient->notifications()->findOrFail($id);

        if ($notification->n_status === 'unread') {
            $notification->update(['n_status' => 'read']);
        }

        return view('notifications.show', compact('notification'));
    }

    public function read($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $recipient = $this->ensureRecipientForUser($user);

        $notification = $recipient->notifications()->findOrFail($id);
        $notification->update(['n_status' => 'read']);

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $recipient = $this->ensureRecipientForUser($user);

        $recipient->notifications()
            ->where('n_status', 'unread')
            ->update(['n_status' => 'read']);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $recipient = $this->ensureRecipientForUser($user);

        $notification = $recipient->notifications()->findOrFail($id);
        $notification->delete();

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification deleted successfully.');
    }
}