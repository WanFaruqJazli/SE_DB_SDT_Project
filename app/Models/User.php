<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Use user_accounts instead of Laravel's default users table
    protected $table = 'user_accounts';

    // Username is the primary key
    protected $primaryKey = 'username'; //PK

    // Username is a string, not an auto-incrementing integer
    public $incrementing = false;

    protected $keyType = 'string';

    // Database table has no created_at or updated_at
    public $timestamps = false;

    // Allow account information to be mass assigned
    protected $fillable = [
        'username',
        'u_name',
        'u_email',
        'u_password',
        'u_role',
        'u_acc_status',
    ];

    // Hide sensitive account information
    protected $hidden = [
        'u_password',
    ];

    // Use u_password as Laravel's authentication password
    public function getAuthPasswordName(): string
    {
        return 'u_password';
    }

    // Use u_email for password reset
    public function getEmailForPasswordReset(): string
    {
        return $this->u_email;
    }

    protected function casts(): array
    {
        return [
            'u_password' => 'hashed',
        ];
    }

    // Link user_accounts (username) to notification_recipients (username)
    public function notificationRecipients()
    {
        return $this->hasMany(NotificationRecipient::class, 'username', 'username');
    }

    // Helper for NGO Admin checks
    public function getIsAdminAttribute(): bool
    {
        return ($this->u_role ?? '') === 'admin';
    }
}
