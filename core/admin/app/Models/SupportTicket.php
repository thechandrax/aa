<?php

namespace App\Models;

use App\Casts\SanitizedHtml;
use App\Enums\SupportTicketPriorityEnum;
use App\Enums\SupportTicketStatusEnum;
use App\Services\Helper\UniqueCodeGenerator;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'attachments' => 'array',
        'priority' => SupportTicketPriorityEnum::class,
        'status' => SupportTicketStatusEnum::class,
        'message' => SanitizedHtml::class,
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function (SupportTicket $supportTicket) {
            $supportTicket->ticket_no = UniqueCodeGenerator::make($supportTicket, 'ticket_no', 6, 'TKT-');
        });
    }

    public function getSearchAttribute()
    {
        return ['ticket_no', 'subject'];
    }

    public function getRouteKeyName()
    {
        return 'ticket_no';
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SupportTicketReply::class, 'support_ticket_id');
    }
}
