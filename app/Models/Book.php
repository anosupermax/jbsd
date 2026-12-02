<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author',
        'description',
        'cover_image',
        'price',
        'purchase_url',
        'pdf',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(BookOrder::class);
    }

    public function getFormattedPriceAttribute(): ?string
    {
        return self::formatPrice($this->price);
    }

    public static function formatPrice(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $clean = preg_replace('/[^0-9.]/', '', $value);

        if ($clean === null || $clean === '' || ! is_numeric($clean)) {
            return $value;
        }

        $number = (float) $clean;
        $decimals = fmod($number, 1.0) !== 0.0 ? 2 : 0;

        return '₦'.number_format($number, $decimals);
    }
}
