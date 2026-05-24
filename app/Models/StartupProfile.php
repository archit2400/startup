<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StartupProfile extends Model
{
    protected $fillable = [
        'user_id', 'startup_name', 'industry', 'funding_stage',
        'description', 'website', 'location', 'team_size',
        'technologies_used', 'logo', 'pitch_deck'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function pitches()
    {
        return $this->hasMany(Pitch::class);
    }
}
