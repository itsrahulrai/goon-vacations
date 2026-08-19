<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ContentBlock extends Model
{
    use HasFactory;

    protected $fillable = ['blockable_type', 'blockable_id', 'title', 'body', 'items', 'sort_order', 'status'];

    protected $casts = ['items' => 'array', 'status' => 'boolean'];

    public function blockable(): MorphTo
    {
        return $this->morphTo();
    }
}
