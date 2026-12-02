<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Album extends Model
{
    public const KIND_GALLERY = 'gallery';

    public const KIND_VIDEO = 'video';

    protected $fillable = [
        'title',
        'slug',
        'kind',
        'description',
        'cover_image',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(AlbumMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->media()->where('type', 'image');
    }

    public function videos(): HasMany
    {
        return $this->media()->where('type', 'video');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeGalleries(Builder $query): Builder
    {
        return $query->where('kind', self::KIND_GALLERY);
    }

    public function scopeVideoGalleries(Builder $query): Builder
    {
        return $query->where('kind', self::KIND_VIDEO);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public static function generateUniqueSlug(string $title, ?self $album = null): string
    {
        $base = Str::slug($title) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($album?->exists, fn (Builder $query) => $query->whereKeyNot($album->getKey()))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    public function coverPath(): ?string
    {
        if ($this->cover_image) {
            return $this->cover_image;
        }

        if ($this->relationLoaded('media')) {
            return $this->media->firstWhere('type', 'image')?->path;
        }

        return $this->media()->where('type', 'image')->value('path');
    }
}
