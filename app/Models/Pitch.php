<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pitch extends Model
{
    protected $fillable = [
        'startup_profile_id',
        'title',
        'industry',
        'description',
        'funding_needed',
        'problem_solved',
        'target_audience',
        'pitch_deck',
    ];

    public function startupProfile()
    {
        return $this->belongsTo(StartupProfile::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }
}
