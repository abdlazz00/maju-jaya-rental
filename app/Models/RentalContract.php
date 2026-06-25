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
        'booking_id',
        'status',
        'agreed_return_date',
        'actual_return_date',
        'late_days',
        'late_fee_per_day',
        'total_late_fee',
        'signed_at',
        'closed_at',
    ];

    protected $casts = [
        'agreed_return_date' => 'date',
        'actual_return_date' => 'date',
        'late_days' => 'integer',
        'late_fee_per_day' => 'decimal:2',
        'total_late_fee' => 'decimal:2',
        'signed_at' => 'datetime',
        'closed_at' => 'datetime',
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
