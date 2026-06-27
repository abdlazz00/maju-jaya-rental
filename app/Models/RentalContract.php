<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalContract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_number',
        'share_token',
        'booking_id',
        'status',
        'agreed_return_date',
        'actual_return_date',
        'late_days',
        'late_fee_per_day',
        'total_late_fee',
        'signed_at',
        'closed_at',
        'dp_percentage',
        'dp_amount',
        'dp_paid',
        'dp_paid_at',
        'dp_payment_method',
        'final_amount',
        'final_paid',
        'final_paid_at',
        'final_payment_method',
    ];

    protected $casts = [
        'agreed_return_date'  => 'date',
        'actual_return_date'  => 'date',
        'late_days'           => 'integer',
        'late_fee_per_day'    => 'decimal:2',
        'total_late_fee'      => 'decimal:2',
        'signed_at'           => 'datetime',
        'closed_at'           => 'datetime',
        'dp_percentage'       => 'decimal:2',
        'dp_amount'           => 'decimal:2',
        'dp_paid'             => 'boolean',
        'dp_paid_at'          => 'datetime',
        'final_amount'        => 'decimal:2',
        'final_paid'          => 'boolean',
        'final_paid_at'       => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class)->withTrashed();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ContractDocument::class, 'contract_id');
    }
}
