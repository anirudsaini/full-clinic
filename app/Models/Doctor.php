<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Doctor Model
     * ==========================================================
     */

    protected $fillable = [

        'user_id',
        'doctor_code',
        'phone',
        'specialization',
        'qualification',
        'experience',
        'consultation_fee',
        'address',
        'status',

    ];

    /**
     * ==========================================================
     * Relationship
     * One Doctor belongs to One User
     * ==========================================================
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}