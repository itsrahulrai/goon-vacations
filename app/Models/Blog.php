<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'title', 'slug', 'image', 'excerpt', 'content', 'author', 'published_at', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_image',
    ];

    protected $casts = ['published_at' => 'datetime', 'status' => 'boolean'];

    protected static function slugSource(): string
    {
        return 'title';
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', true)->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
