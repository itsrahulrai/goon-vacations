<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id', 'title', 'type', 'url', 'route', 'ref_id', 'target',
        'icon', 'css_class', 'position', 'sort_order', 'status',
    ];

    protected $casts = ['status' => 'boolean'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->active()->ordered();
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeRoots(Builder $q): Builder
    {
        return $q->whereNull('parent_id');
    }

    /** Resolve the final href for this menu item. */
    public function getLinkAttribute(): string
    {
        return match ($this->type) {
            'route' => $this->route && \Illuminate\Support\Facades\Route::has($this->route)
                ? route($this->route)
                : url($this->url ?? '/'),
            'package' => $this->url ? url($this->url) : '#',
            'destination' => $this->url ? url($this->url) : '#',
            'cruise' => $this->url ? url($this->url) : '#',
            'service' => $this->url ? url($this->url) : '#',
            'page' => $this->url ? url($this->url) : '#',
            default => $this->url ? (str_starts_with($this->url, 'http') ? $this->url : url($this->url)) : '#',
        };
    }

    public function isActive(): bool
    {
        $link = $this->link;
        if ($link === '#') {
            return false;
        }

        return url(request()->path()) === rtrim($link, '/');
    }
}
