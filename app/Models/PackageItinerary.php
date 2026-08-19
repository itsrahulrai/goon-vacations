<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageItinerary extends Model
{
    use HasFactory;

    protected $table = 'package_itineraries';

    protected $fillable = ['package_id', 'day_number', 'title', 'time_slot', 'description'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
