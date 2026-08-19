<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageHotel extends Model
{
    use HasFactory;

    protected $table = 'package_hotels';

    protected $fillable = ['package_id', 'hotel_name', 'hotel_category', 'room_type', 'nights', 'meal_plan', 'sort_order'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
