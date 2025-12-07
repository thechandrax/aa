<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiTokenLog extends Model
{
    protected $fillable = [
        'model',
        'prompt_token_count',
        'completion_tokens',
        'total_token_count',
    ];
}
