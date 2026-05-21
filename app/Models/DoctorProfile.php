<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id', 
        'specialization', 
        'experience', 
        'fees', 
        'bio', 
        'clinic_address', 
        'contact_number'
    ];

    /**
     * Relationship: Ek profile ek hi User (Doctor) ki hoti hai.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
