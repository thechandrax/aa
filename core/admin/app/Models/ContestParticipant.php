<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestParticipant extends Model
{
    protected $fillable = [
        'score',
        'submitted_at',
        'time_taken',
        'contest_id',
        'prize_id',
        'user_id',
        'status',
    ];

    protected $casts = [
        'status' => \App\Enums\ParticipantStatusEnum::class,
    ];    

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function contestCategory(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(contestCategory::class);
    }    

    public function contest(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Contest::class);
    }

    public function answers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContestAnswer::class, 'contest_participant_id');
    }

    public function prize(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ContestPrize::class, 'prize_id');
    }

}
