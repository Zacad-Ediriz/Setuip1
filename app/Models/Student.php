<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    //
    
    use HasFactory;

    protected $fillable = [
        'school_id', 'name', 'gender', 'date_of_birth', 'caste', 'disability_status',
        'image_path', 'fingerprint_data', 'payment_amount', 'payment_status', 'graduated',
        'created_by', 'updated_by'
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
