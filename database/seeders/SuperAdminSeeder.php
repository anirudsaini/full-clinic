<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Super Admin Seeder
     * ==========================================================
     */
    public function run(): void
    {
        // Agar admin already hai to dobara create mat karo
        if (User::where('email', 'admin@fullclinic.com')->exists()) {
            return;
        }

        User::create([

            // Admin Name
            'name' => 'Super Admin',

            // Login Email
            'email' => 'admin@fullclinic.com',

            // Default Password : 12345678
            'password' => Hash::make('12345678'),

            // Role
            'role' => 'super_admin',

            // Active
            'status' => true,

        ]);
    }
}