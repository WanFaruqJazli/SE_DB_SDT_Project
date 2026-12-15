<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationDispatcher
{
    public static function ensureRecipient($user): NotificationRecipient
    {
        $username = $user->username ?? null;
        $name = $user->u_name ?? $user->full_name ?? $user->name ?? $username ?? 'User';
        $email = $user->u_email ?? $user->email ?? (($username ?: 'user') . '@aware.local');

        $lookup = [];
        if (Schema::hasColumn('notification_recipients', 'username') && !empty($username)) {
            $lookup['username'] = $username;
        } else {
            $lookup['r_email'] = $email;
        }

        return NotificationRecipient::firstOrCreate($lookup, [
            'username'      => $username,
            'r_name'        => $name,
            'r_email'       => $email,
            'date_received' => now()->toDateString(),
            'time_received' => now()->toTimeString(),
        ]);
    }

    public static function dispatchForScreening(
        $parentUser,
        int $assessmentId,
        string $childName,
        int $score,
        string $riskLevel
    ): void {
        $nowDate = now()->toDateString();
        $nowTime = now()->toTimeString();
        $normalizedRisk = strtolower(trim($riskLevel));
        $isHigh = str_contains($normalizedRisk, 'high');
        $isMedium = str_contains($normalizedRisk, 'medium');

        // 1. Ensure Parent recipient record exists
        $parentRecipient = self::ensureRecipient($parentUser);

        // 2. Always notify Parent that screening results are available
        Notification::create([
            'assessment_id' => $assessmentId,
            'recipient_id'  => $parentRecipient->recipient_id,
            'n_date'        => $nowDate,
            'n_time'        => $nowTime,
            'n_status'      => 'unread',
            'n_type'        => 'Screening Results Available',
            'n_message'     => "{$childName}'s M-CHAT-R screening is complete (Score: {$score}/20 — {$riskLevel}). Tap View to inspect the full result and recommended next steps.",
        ]);

        // 3. Schedule/log periodic 3-month re-screening reminder
        $nextDate = now()->addMonths(3)->format('d M Y');
        Notification::create([
            'assessment_id' => $assessmentId,
            'recipient_id'  => $parentRecipient->recipient_id,
            'n_date'        => $nowDate,
            'n_time'        => $nowTime,
            'n_status'      => 'unread',
            'n_type'        => 'Upcoming M-CHAT-R Screening',
            'n_message'     => "Periodic developmental check reminder: please schedule {$childName}'s next M-CHAT-R screening around {$nextDate}.",
        ]);

        // 4. If High Risk (or Medium Risk), send Alert to Parent AND notify all NGO Admins in user_accounts
        if ($isHigh || $isMedium) {
            Notification::create([
                'assessment_id' => $assessmentId,
                'recipient_id'  => $parentRecipient->recipient_id,
                'n_date'        => $nowDate,
                'n_time'        => $nowTime,
                'n_status'      => 'unread',
                'n_type'        => 'Screening Follow-up Recommended',
                'n_message'     => $isHigh
                    ? "High-Risk Alert for {$childName} (Score: {$score}/20). Prompt specialist developmental evaluation is recommended. An ESR care coordinator has been notified."
                    : "Medium-Risk Follow-up for {$childName} (Score: {$score}/20). A follow-up developmental check with a healthcare professional is recommended.",
            ]);

            $table = Schema::hasTable('user_accounts') ? 'user_accounts' : 'users';
            $admins = DB::table($table)
                ->whereRaw("LOWER(COALESCE(u_role, '')) != ?", ['parent'])
                ->get();

            $parentName = $parentUser->u_name ?? $parentUser->full_name ?? $parentUser->name ?? $parentUser->username;

            foreach ($admins as $admin) {
                if (($admin->username ?? null) === ($parentUser->username ?? null)) {
                    continue;
                }

                $adminRecipient = self::ensureRecipient($admin);

                Notification::create([
                    'assessment_id' => $assessmentId,
                    'recipient_id'  => $adminRecipient->recipient_id,
                    'n_date'        => $nowDate,
                    'n_time'        => $nowTime,
                    'n_status'      => 'unread',
                    'n_type'        => $isHigh ? 'High-Risk Case Alert' : 'Screening Results Available',
                    'n_message'     => ($isHigh ? '[HIGH-RISK CASE] ' : '[MEDIUM-RISK CASE] ')
                        . "Child {$childName} (Parent: {$parentName}) scored {$score}/20 ({$riskLevel}). Please review and send a follow-up recommendation.",
                ]);
            }
        }
    }
}