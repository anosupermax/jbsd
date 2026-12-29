<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlbumMedia extends Model
{
    protected $table = 'album_media';

    protected $fillable = [
        'album_id',
        'type',
        'path',
        'title',
        'caption',
        'alt',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'views' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function isImage(): bool
    {
        return $this->type === 'image';
    }
}
