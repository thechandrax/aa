<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizTranslation extends Model
{
    use \Cviebrock\EloquentSluggable\Sluggable;

    public $timestamps = false;

    protected $fillable = [
        'quiz_id',
        'locale',
        'title',
        'slug',
        'tags',
        'description',
    ];

    public $casts = [
        'tags' => 'array',
    ];

    public function quiz(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['title', 'id'],
            ],
        ];
    }
}
