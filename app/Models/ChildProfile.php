<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildProfile extends Model
{
    // Database table
    protected $table = 'child_profiles';

    // Primary key
    protected $primaryKey = 'child_id';

    // Child ID is auto-incrementing
    public $incrementing = true;

    protected $keyType = 'int';

    // Database table has no timestamps
    public $timestamps = false;

    // Attributes allowed for mass assignment
    protected $fillable = [
        'parent_id',
        'c_name',
        'date_of_birth',
        'ic_num',
        'gender',
        'medical_history',
    ];

    // Automatically convert date_of_birth into a date object
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    // Connect child profile to its parent
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            ParentProfile::class,
            'parent_id',
            'parent_id'
        );
    }
}