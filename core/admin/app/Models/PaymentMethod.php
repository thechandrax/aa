<?php

namespace App\Models;

use App\Services\Payment\PaymentMethodReserve;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'supported_currencies' => 'array',
        'meta' => 'array',
        'is_test' => 'boolean',
    ];

    public function getSearchAttribute()
    {
        return [
            'name',
        ];
    }

    public function totalCharge(float $amount)
    {
        $charge = 0;
        $charge = $this->percent_charge ? ($amount * $this->percent_charge) / 100 : 0;

        return $charge + $this->fixed_charge ?? 0;
    }

    public function isValidPaymentAmount(float $amount)
    {
        return $amount >= $this->min && $amount <= $this->max;
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url($value) : '',
        );
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', '=', 'active');
    }

    public static function generateMethods()
    {
        PaymentMethodReserve::make();
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payment::class, 'payment_method_id');
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Transaction::class, 'ref');
    }


    // public function scopeDeposit(Builder $query): Builder
    // {
    //     return $query->where('type', 'deposit');
    // }


}
