<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassportDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'applicant_name',
        'national_id',
        'date_of_birth',
        'phone',
        'kind',
        'previous_passport_number',
        'governorate',
        'city',
        'pickup_location',
        'companions_count',
        'passport_type',
        'priority',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
