<?php

namespace Database\Seeders;

use App\DataAccess\NotificationDA;
use App\Models\Notification;
use App\Models\UserAccount;
use Illuminate\Database\Seeder;

class NotificationDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new \RuntimeException('Demo notifications are for local development only.');
        }
        // Fictional demonstration data. Do not run against a real patient database.
        $parent = UserAccount::findOrFail('parent_demo');
        $da = app(NotificationDA::class);
        $recipient = $da->recipient($parent);
        if (Notification::withTrashed()->where('recipient_id', $recipient->recipient_id)->exists()) {
            $this->command->warn('Demo inbox already contains notifications. No samples added.');
            return;
        }
        $samples = [
            ['Screening Completed', 'Demo: Thank you for completing screening. Review your results in the portal.', 'read', '08:33:00'],
            ['Assessment Reminder', 'Demo: Please review your recommended assessment next steps.', 'read', '09:43:00'],
            ['Screening Follow-up Recommended', 'Demo: Please seek advice from a qualified healthcare professional for further assessment.', 'read', '10:25:00'],
            ['Screening Results Available', 'Demo: Your screening result is now available.', 'unread', '10:58:00'],
            ['Upcoming M-CHAT-R Screening', 'Demo: Please review your screening plan and complete the assessment when appropriate.', 'unread', '11:35:00'],
        ];
        foreach ($samples as [$type, $message, $status, $time]) {
            $n = $da->saveNotification($parent, $type, $message);
            $n->update(['n_status' => $status, 'n_time' => $time]);
        }
    }
}
