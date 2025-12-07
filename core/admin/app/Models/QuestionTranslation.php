<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionTranslation extends Model
{
    use \Cviebrock\EloquentSluggable\Sluggable;

    public $timestamps = false;

    protected $fillable = [
        'questionable_id',
        'questionable_type',
        'locale',
        'question_text',
        'slug',
        'question_explanation',
        'answer_explanation',
        'hints',
    ];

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
                'source' => 'question_text',
            ],
        ];
    }

    public function questionable()
    {
        return $this->morphTo();
    }
}
