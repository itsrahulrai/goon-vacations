<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $table = 'activities';

    protected $fillable = ['name', 'slug', 'image', 'link', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }
}
