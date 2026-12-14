<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunicationBoard extends Model
{
    protected $table = 'communication_boards';

    protected $primaryKey = 'board_id';

    public $timestamps = false;

    protected $fillable = ['child_id', 'board_name', 'last_updated'];

    protected function casts(): array
    {
        return [
            'child_id' => 'integer',
            'last_updated' => 'datetime',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_id', 'child_id');
    }

    public function icons(): HasMany
    {
        return $this->hasMany(VisualIcon::class, 'board_id', 'board_id');
    }

    public function touchLastUpdated(): void
    {
        $this->forceFill(['last_updated' => now()])->save();
    }
}
