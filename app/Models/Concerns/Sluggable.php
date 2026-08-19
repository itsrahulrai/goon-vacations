<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait Sluggable
{
    public static function bootSluggable(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $source = $model->{static::slugSource()} ?? '';
                $slug = Str::slug($source);
                $base = $slug;
                $i = 1;
                while (static::where('slug', $slug)->where('id', '!=', $model->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $model->slug = $slug;
            }
        });
    }

    protected static function slugSource(): string
    {
        return 'name';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
