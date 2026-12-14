<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;

    protected $table = 'notifications';
    protected $primaryKey = 'notification_id';
    public $timestamps = false;
    protected $fillable = ['assessment_id', 'recipient_id', 'n_date', 'n_time', 'n_status', 'n_type', 'n_message'];
    protected $casts = ['n_date' => 'date'];

    const REMINDERS = ['Upcoming M-CHAT-R Screening', 'Assessment Reminder'];
    const RESULTS = ['Screening Results Available', 'Screening Completed'];
    const ALERTS = ['Screening Follow-up Recommended', 'High-Risk Case Alert'];

    public function recipient()
    {
        return $this->belongsTo(NotificationRecipient::class, 'recipient_id', 'recipient_id');
    }

    public function assessment()
    {
        return $this->belongsTo(ScreeningAssessment::class, 'assessment_id', 'assessment_id');
    }
}
