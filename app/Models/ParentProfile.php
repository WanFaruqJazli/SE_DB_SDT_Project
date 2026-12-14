<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParentProfile extends Model
{
    // Database table
    protected $table = 'parents';

    // Primary key
    protected $primaryKey = 'parent_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    // Attributes allowed for mass assignment
    protected $fillable = [
        'parent_id',
        'username',
        'contact_no',
        'address',
        'relationship_to_child',
    ];

    // Connect parent profile to user account
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // One parent can register multiple children
    public function children(): HasMany
    {
        return $this->hasMany(ChildProfile::class, 'parent_id', 'parent_id');
    }
}
