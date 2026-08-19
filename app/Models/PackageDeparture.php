<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageDeparture extends Model
{
    use HasFactory;

    protected $table = 'package_departures';

    protected $fillable = ['package_id', 'departure_date', 'price', 'seats', 'status'];

    protected $casts = ['departure_date' => 'date', 'status' => 'boolean', 'price' => 'decimal:2'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
