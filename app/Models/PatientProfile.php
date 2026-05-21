<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    protected $fillable = [
        'user_id',
        'age',
        'blood_group',
        'weight',
        'allergies'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
