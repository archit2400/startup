<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'opportunity_id', 'startup_profile_id', 'status'
    ];

    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function startupProfile()
    {
        return $this->belongsTo(StartupProfile::class);
    }
}
