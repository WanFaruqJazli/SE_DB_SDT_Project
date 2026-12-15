<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\ScreeningAssessment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NotificationWriter
{
    // Store one message and a separate inbox record for each recipient.
    public function save(array $data, array $userIds): Notification
    {
        return DB::transaction(function () use ($data, $userIds) {
            $notification = isset($data['event_key'])
                ? Notification::firstOrCreate(['event_key' => $data['event_key']], $data)
                : Notification::create($data);
            foreach (array_unique($userIds) as $id) {
                $notification->recipients()->firstOrCreate(['user_id' => $id]);
            }
            return $notification;
        });
    }

    // Call this after the screening module saves a completed assessment.
    public function screeningCompleted(ScreeningAssessment $assessment): void
    {
        $child = $assessment->child;
        $risk = strtolower($assessment->risk_level);
        $advice = match ($risk) {
            'low' => 'Continue monitoring development and discuss any concerns with a healthcare professional.',
            'medium' => 'Discuss the result with a healthcare professional and arrange the recommended follow-up interview.',
            'high' => 'Please seek a professional developmental assessment and discuss early support.',
        };
        $this->save([
            'screening_assessment_id' => $assessment->id,
            'event_key' => 'result:'.$assessment->id,
            'type' => 'screening_result',
            'title' => 'Screening Results Available',
            'message' => $child->name.' has a '.strtoupper($risk).' screening result ('.$assessment->score.'/20). '.$advice.' Screening is not a diagnosis.',
        ], [$child->user_id]);
        if ($risk === 'high') {
            $ids = User::where('is_admin', true)->pluck('id')->all();
            $ids[] = $child->user_id;
            $this->save([
                'screening_assessment_id' => $assessment->id,
                'event_key' => 'high:'.$assessment->id,
                'type' => 'alert',
                'title' => 'High-Risk Screening Alert',
                'message' => $child->name.' has a HIGH screening result ('.$assessment->score.'/20). Professional follow-up is recommended. This is not a diagnosis.',
            ], $ids);
        }
    }

    public function sendDueReminders(): int
    {
        $count = 0;
        ScreeningAssessment::with('child.parent')->whereNotNull('reminder_due_at')
            ->whereDate('reminder_due_at', '<=', today())->chunkById(100, function ($assessments) use (&$count) {
                foreach ($assessments as $assessment) {
                    // Do not remind for an older assessment after a newer one has been saved.
                    if (ScreeningAssessment::where('child_profile_id', $assessment->child_profile_id)->where('id', '>', $assessment->id)->exists()) {
                        continue;
                    }
                    if (! $assessment->child->parent->reminders_enabled) {
                        continue;
                    }
                    $key = 'reminder:'.$assessment->id.':'.$assessment->reminder_due_at->toDateString();
                    if (Notification::where('event_key', $key)->exists()) {
                        continue;
                    }
                    $this->save([
                        'screening_assessment_id' => $assessment->id,
                        'event_key' => $key,
                        'type' => 'reminder',
                        'title' => 'Assessment Reminder',
                        'message' => 'A follow-up reminder is due for '.$assessment->child->name.'. Review the previous assessment and follow professional advice.',
                    ], [$assessment->child->user_id]);
                    $count++;
                }
            });
        return $count;
    }
}
