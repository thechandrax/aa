<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestPrize extends Model
{
    protected $table = 'contest_prizes';

    protected $fillable = [
        'contest_id',
        'name',
        'amount',
        'rank',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'rank' => 'integer',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }
}
