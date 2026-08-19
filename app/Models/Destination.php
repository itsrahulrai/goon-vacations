<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'category_id', 'name', 'slug', 'image', 'icon', 'thumbnail', 'banner', 'tagline',
        'badge', 'badge_color', 'description', 'show_on_home', 'featured', 'sort_order',
        'status', 'meta_title', 'meta_description', 'meta_keywords',
    ];

    protected $casts = [
        'status' => 'boolean', 'featured' => 'boolean', 'show_on_home' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('name');
    }

    public function getUrlAttribute(): string
    {
        return route('destination.show', $this->slug);
    }
}
