<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimonials';

    protected $fillable = [
        'name',
        'designation',
        'image',
        'description',
        'status',
    ];

    public function getSearchAttribute()
    {
        return [
            'name',
            'designation',
        ];
    }
}
