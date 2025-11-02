<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class School extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'district_id', 'name', 'school_type', 'year_established', 'medium_of_instruction',
        'address', 'latitude', 'longitude', 'altitude',
        'has_electricity', 'has_water', 'has_toilets',
        'created_by', 'updated_by'
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}

