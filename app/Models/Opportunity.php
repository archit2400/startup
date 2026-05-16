<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
        'corporate_profile_id', 'title', 'description', 'budget',
        'deadline', 'industry', 'requirements'
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function corporateProfile()
    {
        return $this->belongsTo(CorporateProfile::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function savedByUsers()
    {
        return $this->belongsToMany(User::class, 'saved_opportunities')->withTimestamps();
    }
}
