<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NGOAdmin extends Model
{
    // Database table
    protected $table = 'ngo_admins';

    // Primary key
    protected $primaryKey = 'admin_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    // Attributes allowed for mass assignment
    protected $fillable = [
        'admin_id',
        'username',
        'admin_position',
        'department',
        'office_phone',
    ];

    // Connect NGO Admin profile to user account
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }
}
