<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'code',
        'symbol',
        'symbol_position',
        'thousand_separator',
        'decimal_separator',
        'precision',
        'rate',
        'is_default',
    ];

    private static $defaultCurr;

    public function getSearchAttribute()
    {
        return [
            'name',
            'code',
        ];
    }

    public static function getDefaultCurrency($code = null)
    {
        if (! self::$defaultCurr) {
            self::$defaultCurr = self::query()->where('is_default', true)->select('name', 'code', 'symbol', 'symbol_position', 'thousand_separator', 'decimal_separator', 'precision', 'rate', 'is_default')->first();
        }

        if ($code && self::$defaultCurr->code == $code) {
            return self::$defaultCurr;
        }

        return self::$defaultCurr;
    }
}
