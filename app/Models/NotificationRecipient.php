<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationRecipient extends Model
{
    protected $table = 'notification_recipients';
    protected $primaryKey = 'recipient_id';
    public $timestamps = false;
    protected $fillable = ['username', 'r_name', 'r_email', 'date_received', 'time_received'];

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'recipient_id', 'recipient_id');
    }

    public function userAccount()
    {
        return $this->belongsTo(UserAccount::class, 'username', 'username');
    }
}
