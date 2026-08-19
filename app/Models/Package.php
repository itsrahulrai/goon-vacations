<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, SoftDeletes, Sluggable;

    protected $fillable = [
        'category_id', 'destination_id', 'name', 'slug', 'package_code', 'thumbnail', 'banner',
        'badge', 'badge_color', 'location', 'duration', 'days', 'nights', 'group_size',
        'package_type', 'date_text', 'starting_price', 'offer_price', 'discount', 'gst_percentage', 'rating',
        'short_description', 'description', 'terms_conditions', 'important_notes',
        'cancellation_policy', 'payment_policy', 'featured', 'popular', 'sort_order', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_image',
    ];

    protected $casts = [
        'status' => 'boolean', 'featured' => 'boolean', 'popular' => 'boolean',
        'starting_price' => 'decimal:2', 'offer_price' => 'decimal:2',
        'discount' => 'decimal:2', 'gst_percentage' => 'decimal:2', 'rating' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(PackageGallery::class)->orderBy('sort_order');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(PackageDeparture::class)->orderBy('departure_date');
    }

    public function hotels(): HasMany
    {
        return $this->hasMany(PackageHotel::class)->orderBy('sort_order');
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(PackageItinerary::class)->orderBy('day_number');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PackageItem::class)->orderBy('sort_order');
    }

    public function inclusions()
    {
        return $this->items->where('type', 'inclusion')->values();
    }

    public function exclusions()
    {
        return $this->items->where('type', 'exclusion')->values();
    }

    public function highlights()
    {
        return $this->items->where('type', 'highlight')->values();
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(PackageFaq::class)->orderBy('sort_order');
    }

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
        return $q->orderBy('sort_order')->orderByDesc('id');
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('featured', true);
    }

    public function getUrlAttribute(): string
    {
        return route('packages.show', $this->slug);
    }

    public function getFinalPriceAttribute(): float
    {
        return (float) ($this->offer_price ?: $this->starting_price);
    }

    /** Highlights grouped by their group_title, preserving order */
    public function groupedHighlights()
    {
        return $this->highlights()->groupBy('group_title');
    }
}
