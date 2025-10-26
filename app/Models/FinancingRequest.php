<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancingRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'income_usd',
        'down_payment_usd',
        'desired_price_usd',
        'city_state_us',
        'citizenship',
        'message',
        'status',
        'admin_response',
        'responded_at',
        'notes',
    ];

    protected $casts = [
        'income_usd' => 'decimal:2',
        'down_payment_usd' => 'decimal:2',
        'desired_price_usd' => 'decimal:2',
        'responded_at' => 'datetime',
    ];

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeResponded($query)
    {
        return $query->where('status', 'responded');
    }
}

