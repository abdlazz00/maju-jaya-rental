<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number',
        'vehicle_id',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_nik',
        'customer_address',
        'start_date',
        'end_date',
        'total_days',
        'price_per_day',
        'total_price',
        'status',
        'notes',
        'booked_by_admin',
        'admin_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_days' => 'integer',
        'price_per_day' => 'decimal:2',
        'total_price' => 'decimal:2',
        'booked_by_admin' => 'boolean',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')->withTrashed();
    }

    public function contract(): HasOne
    {
        return $this->hasOne(RentalContract::class);
    }
}
