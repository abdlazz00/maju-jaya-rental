<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'license_plate',
        'color',
        'transmission',
        'seat_capacity',
        'fuel_type',
        'luggage_capacity',
        'vin',
        'engine_number',
        'stnk_number',
        'stnk_expired_date',
        'price_per_day',
        'status',
        'description',
    ];

    protected $casts = [
        'year' => 'integer',
        'seat_capacity' => 'integer',
        'luggage_capacity' => 'integer',
        'stnk_expired_date' => 'date',
        'price_per_day' => 'decimal:2',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(VehiclePhoto::class)->orderBy('order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
