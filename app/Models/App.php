<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class App extends Model
{
    protected $fillable = [
        'name', 'slug', 'tagline', 'description', 'category', 'url', 'icon_path',
        'color', 'features', 'is_published', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_featured' => 'boolean', 'installs' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->reviews()->where('is_hidden', false)->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /** Adds rating_avg and rating_count (visible reviews only). */
    public function scopeWithRatings($query)
    {
        return $query
            ->withAvg(['reviews as rating_avg' => fn ($q) => $q->where('is_hidden', false)], 'rating')
            ->withCount(['reviews as rating_count' => fn ($q) => $q->where('is_hidden', false)]);
    }

    public function iconUrl(): string
    {
        return $this->icon_path ? Storage::disk('public')->url($this->icon_path) : asset('images/app-placeholder.svg');
    }

    /** The category in the visitor's language, or as the admin typed it when there is no translation. */
    public static function categoryLabel(string $category): string
    {
        return trans('store.categories')[$category] ?? $category;
    }

    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $this->features))));
    }

    public function installsLabel(): string
    {
        $n = $this->installs;
        if ($n >= 1_000_000) {
            return rtrim(rtrim(number_format($n / 1_000_000, 1), '0'), '.').'M+';
        }
        if ($n >= 1_000) {
            return rtrim(rtrim(number_format($n / 1_000, 1), '0'), '.').'K+';
        }

        return (string) $n;
    }
}
