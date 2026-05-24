<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateProfile extends Model
{
    protected $fillable = [
        'user_id', 'company_name', 'industry', 'description',
        'website', 'company_size', 'logo'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function opportunities()
    {
        return $this->hasMany(Opportunity::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }
}
