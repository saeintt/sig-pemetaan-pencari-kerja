<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSeeker extends Model
{
    protected $table = 'job_seekers';
    
    protected $fillable = [
        'district_name',
        'total_seekers',
        'male_seekers',
        'female_seekers',
        'registered_this_year',
        'placed_this_year',
        'data_year',
        'notes'
    ];
    
    // Accessor untuk format angka
    public function getFormattedTotalAttribute()
    {
        return number_format($this->total_seekers, 0, ',', '.');
    }
    
    // Scope untuk filter tahun
    public function scopeForYear($query, $year)
    {
        return $query->where('data_year', $year);
    }
}