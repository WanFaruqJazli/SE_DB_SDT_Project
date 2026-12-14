<details class="relative flex-shrink-0">
    <summary aria-label="Notification options" class="list-none cursor-pointer p-2 text-slate-600 text-lg leading-none">⋮</summary>
    <form method="POST" action="{{ route('notifications.destroy', $notification->notification_id) }}" onsubmit="return confirm('Delete this notification from your inbox?')" class="absolute right-0 top-8 z-10 rounded-md shadow-lg border border-slate-200 bg-white p-1">
        @csrf @method('DELETE')
        <button class="px-5 py-2 text-sm text-red-700 hover:bg-red-50 rounded-md">Delete</button>
    </form>
</details>
