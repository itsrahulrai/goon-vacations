<?php

namespace App\Models;

use App\Models\Concerns\HasContentBlocks;
use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cruise extends Model
{
    use HasContentBlocks, HasFactory, SoftDeletes, Sluggable;

    protected $fillable = [
        'name', 'slug', 'badge', 'title', 'location', 'thumbnail', 'banner', 'intro',
        'cta_title', 'cta_text', 'starting_price', 'offer_price', 'gst_percentage', 'rating', 'featured',
        'sort_order', 'status', 'meta_title', 'meta_description', 'meta_keywords',
        'canonical_url', 'og_image',
    ];

    protected $casts = ['status' => 'boolean', 'featured' => 'boolean', 'rating' => 'decimal:2', 'gst_percentage' => 'decimal:2'];

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'bookable');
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
        return route('cruises.show', $this->slug);
    }

    public function getFinalPriceAttribute(): float
    {
        return (float) ($this->offer_price ?: $this->starting_price);
    }
}
