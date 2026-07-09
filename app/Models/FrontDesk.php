<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrontDesk extends Model
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Front Desk Model
     * ==========================================================
     */

    protected $fillable = [

        'user_id',
        'employee_code',
        'phone',
        'address',
        'status',

    ];

    /**
     * ==========================================================
     * Relationship
     * One Front Desk belongs to One User
     * ==========================================================
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}