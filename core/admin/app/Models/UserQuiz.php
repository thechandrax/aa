<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserQuiz extends Model
{
    protected $fillable = [
        'user_id',
        'quiz_id',
        'score',
        'taken_time',
        'status',
    ];

    protected $casts = [
        'status' => \App\Enums\UserQuizStatusEnum::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class, 'user_quiz_id');
    }

    public function UserLevels()
    {
        return $this->hasMany(QuizUserLevel::class, 'user_quiz_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', \App\Enums\UserQuizStatusEnum::PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', \App\Enums\UserQuizStatusEnum::COMPLETED);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', \App\Enums\UserQuizStatusEnum::IN_PROGRESS);
    }
}
