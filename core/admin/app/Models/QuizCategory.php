<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizCategory extends Model
{
    use \Cviebrock\EloquentSluggable\Sluggable, HasFactory;

    protected $fillable = ['title', 'slug','icon'];

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'category_id');
    }

    public function getSearchAttribute()
    {
        return [
            'title',
        ];
    }
}
