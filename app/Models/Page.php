<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'title', 'slug', 'banner', 'content', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_image',
    ];

    protected $casts = ['status' => 'boolean'];

    protected static function slugSource(): string
    {
        return 'title';
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }
}
