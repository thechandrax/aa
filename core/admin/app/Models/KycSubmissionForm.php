<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KycSubmissionForm extends Model
{
    protected $fillable = [
        'kyc_submission_id',
        'kyc_form_id',
        'value',
    ];

    public $timestamps = false;

    public function kycSubmission(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(KycSubmission::class);
    }

    public function kycForm(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(KycForm::class);
    }
}
