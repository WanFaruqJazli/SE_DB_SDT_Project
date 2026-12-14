<?php

namespace Database\Seeders;

use App\DataAccess\NotificationDA;
use App\Models\Notification;
use App\Models\UserAccount;
use Illuminate\Database\Seeder;

class NotificationNgoDemoSeeder extends Seeder
{
    public function run(): void
    {
        // This is only a fictional inbox example. It does not create a screening result.
        if (!app()->environment('local')) {
            throw new \RuntimeException('Demo notifications are for local development only.');
        }

        $admin = UserAccount::where('username', 'admin_demo')
            ->where('u_role', 'ngo_admin')->firstOrFail();
        $dataAccess = app(NotificationDA::class);
        $recipient = $dataAccess->recipient($admin);

        // Do not duplicate the example when running the seeder again.
        $exists = Notification::withTrashed()
            ->where('recipient_id', $recipient->recipient_id)
            ->where('n_message', 'like', 'Demo: Fictional high-risk case%')->exists();
        if ($exists) {
            return;
        }

        $dataAccess->saveNotification($admin, 'High-Risk Case Alert',
            'Demo: Fictional high-risk case. A sample child has a high-risk screening result. Review the alert and open the report dashboard. This is sample data, not a real screening result.');
    }
}
