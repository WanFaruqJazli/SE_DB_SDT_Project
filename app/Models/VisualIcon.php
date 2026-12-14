<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisualIcon extends Model
{
    protected $table = 'visual_icons';

    protected $primaryKey = 'icon_id';

    public $timestamps = false;

    protected $fillable = ['board_id', 'admin_id', 'icon_label', 'image_path', 'audio_text', 'category', 'is_custom'];

    protected function casts(): array
    {
        return [
            'board_id' => 'integer',
            'is_custom' => 'boolean',
        ];
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(CommunicationBoard::class, 'board_id', 'board_id');
    }

    public function imageUrl(): string
    {
        return $this->is_custom
            ? route('communication.icons.image', $this->icon_id)
            : asset($this->image_path);
    }
}
