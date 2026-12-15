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

    protected $table = 'user_accounts';
    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'u_name',
        'u_email',
        'u_password',
        'u_role',
        'u_acc_status',
    ];

    protected $hidden = [
        'u_password',
    ];

    public function getAuthPasswordName(): string
    {
        return 'u_password';
    }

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

    public function parentProfile()
    {
        return $this->hasOne(ParentProfile::class, 'username', 'username');
    }

    public function ngoAdmin()
    {
        return $this->hasOne(NGOAdmin::class, 'username', 'username');
    }

    public function notificationRecipients()
    {
        return $this->hasMany(NotificationRecipient::class, 'username', 'username');
    }

    // Fixed: DB enum uses 'ngo_admin'
    public function getIsAdminAttribute(): bool
    {
        return in_array($this->u_role ?? '', ['ngo_admin', 'admin'], true);
    }
}