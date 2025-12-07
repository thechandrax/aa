<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts()
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function getSearchAttribute()
    {
        return [
            'title',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePage($query)
    {
        return $query->where('type', 'page');
    }

    public function sections(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(FrontendSection::class, PageSection::class, 'page_id', 'section_id')->orderBy('order');
    }

    public function seo(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Seo::class, 'model', 'model_type', 'model_id');
    }

    public function menu(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(MenuItem::class);
    }
}
