<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KycForm extends Model
{
    protected $fillable = [
        'label',
        'field_type',
        'required',
        'options',
        'placeholder',
        'position',
        'instructions',
    ];

    public $timestamps = false;

    protected $casts = [
        'required' => 'boolean',
        'options' => 'array',
    ];
}
