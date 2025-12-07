<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'payment_method_id',
        'payment_identifier',
        'gateway_id',
        'amount',
        'charge',
        'payable',
        'conversion_rate',
        'type',
        'meta',
        'currency',
        'status',
    ];

    protected $appends = [
        'converted_amount',
        'medium',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'status' => PaymentStatusEnum::class,
            'type' => PaymentTypeEnum::class,
        ];
    }

    public function medium(): Attribute
    {
        return new Attribute(
            get: fn ($value) => $this?->paymentMethod?->name,
        );
    }

    public function convertedAmount(): Attribute
    {
        return new Attribute(
            get: fn ($value) => $this->payable * $this->conversion_rate,
        );
    }

    public function currencyRate(): Attribute
    {
        return new Attribute(
            get: fn () => Currency::where('code', $this->currency)->first()?->rate ?? 0,
        );
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatusEnum::PENDING;
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deposit(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Deposit::class);
    }
}
