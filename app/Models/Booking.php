<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['pending', 'confirmed', 'cancelled', 'completed'];
    public const PAYMENT_STATUSES = ['unpaid', 'partial', 'paid', 'refunded'];

    protected $fillable = [
        'booking_code', 'user_id', 'bookable_type', 'bookable_id', 'customer_name',
        'customer_email', 'customer_phone', 'travel_date', 'adults', 'children', 'infants',
        'rooms', 'special_request', 'base_amount', 'discount_amount', 'tax_amount', 'gst_percentage',
        'total_amount', 'paid_amount', 'currency', 'status', 'payment_status',
        'admin_note', 'confirmed_at', 'cancelled_at',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'base_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function scopeStatus(Builder $q, string $status): Builder
    {
        return $q->where('status', $status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'success',
            'cancelled' => 'danger',
            'completed' => 'primary',
            default => 'warning',
        };
    }

    public function getTotalTravellersAttribute(): int
    {
        return (int) $this->adults + (int) $this->children + (int) $this->infants;
    }
}
