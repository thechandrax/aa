<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionLevel extends Model
{
    use HasFactory;

    protected $table = 'question_levels';

    protected $fillable = [
        'level_id',
        'quiz_id',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class, 'question_level_id');
    }

    public function userLevels()
    {
        return $this->hasMany(QuizUserLevel::class, 'question_level_id');
    }
}
