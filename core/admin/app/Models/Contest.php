<?php

namespace App\Models;

use App\Enums\ContestStatusEnum;
use App\Enums\DifficultyLevelEnums;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Contest extends Model
{
    use HasFactory;

    protected $table = 'contests';

    protected $fillable = [
        'category_id',
        'image',
        'contest_level',
        'banner_image',
        'start_time',
        'end_time',
        'status',
        'is_free',
        'entry_fee',
        'is_featured',
        'participant_limit',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'status' => ContestStatusEnum::class,
        'contest_level' => DifficultyLevelEnums::class,
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'participant_limit' => 'integer',
    ];

    protected $appends = [
        'translation',
        'contest_level_name',
        'status_name',
    ];

    public function getContestLevelNameAttribute(): string
    {
        return $this->contest_level->label();
    }

    public function getStatusNameAttribute(): string
    {
        return $this->status->label();
    }

    public function translation(): Attribute
    {
        return new Attribute(
            get: function ($value) {
                $frontendLangCode = Cache::get('frontend_lang_code'.\request()->ip());
                $code = \request()->wantsJson() ? $frontendLangCode : app()->getLocale();
                $translation = $this->translations()->where('locale', $code)->first();

                return $translation ? $translation : $this->translations()->first();
            },
        );
    }

    public function scopeActive($query)
    {
        return $query->where('status', '!=', ContestStatusEnum::DRAFT);
    }

    public function scopeUpcoming($query)
    {
        $query->where('status', ContestStatusEnum::UPCOMING)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now());
    }

    public function scopeRunning($query)
    {
        $query->where('status', ContestStatusEnum::RUNNING);
    }

    public function scopeCompleted($query)
    {
        $query->where('status', ContestStatusEnum::COMPLETED);
    }

    public function translations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContestTranslation::class);
    }

    public function winners(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContestWinner::class, 'contest_id');
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favorable');
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ContestCategory::class, 'category_id');
    }

    public function prizes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContestPrize::class, 'contest_id');
    }

    public function questions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContestQuestion::class, 'contest_id');
    }

    public function participants()
    {
        return $this->hasMany(ContestParticipant::class);
    }

    public function getSearchAttribute()
    {
        return [
            'contest_level',
            'status',
            'translations.title',
            'translations.description',
        ];
    }
}
