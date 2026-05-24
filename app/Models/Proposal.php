<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $fillable = [
        'corporate_profile_id',
        'pitch_id',
        'message',
        'status',
    ];

    public function corporateProfile()
    {
        return $this->belongsTo(CorporateProfile::class);
    }

    public function pitch()
    {
        return $this->belongsTo(Pitch::class);
    }
}
