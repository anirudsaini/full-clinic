<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Patient Model
     * ==========================================================
     */

    protected $fillable = [

        'patient_code',

        'name',

        'gender',

        'age',

        'phone',

        'email',

        'blood_group',

        'address',

        'status',

    ];
}