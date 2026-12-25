<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSeekerDetailed extends Model
{
    protected $table = 'job_seekers_detailed';
    
    protected $fillable = [
        'district_name',
        'education_level',
        'male_seekers',
        'female_seekers',
        'total_seekers',
    ];
}