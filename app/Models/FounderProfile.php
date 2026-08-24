<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FounderProfile extends Model
{
    protected $table = 'founder_profile';

    protected $fillable = [
        'name', 'designation', 'qualification', 'experience',
        'photo', 'short_bio', 'full_bio', 'email', 'phone',
        'linkedin_url', 'achievements', 'expertise_areas',
    ];

    protected $casts = [
        'achievements' => 'array',
        'expertise_areas' => 'array',
    ];

    public static function instance(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
