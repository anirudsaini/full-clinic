<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ==========================================================
     * Add Role & Status to Users Table
     * Project : Full Clinic
     * ==========================================================
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | User Role
            |--------------------------------------------------------------------------
            | super_admin
            | doctor
            | frontdesk
            */

            $table->enum('role', [
                'super_admin',
                'doctor',
                'frontdesk'
            ])->default('frontdesk')->after('password');

            /*
            |--------------------------------------------------------------------------
            | User Status
            |--------------------------------------------------------------------------
            | 1 = Active
            | 0 = Inactive
            */

            $table->boolean('status')
                  ->default(true)
                  ->after('role');

        });
    }

    /**
     * ==========================================================
     * Reverse Migration
     * ==========================================================
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'role',
                'status'
            ]);

        });
    }
};