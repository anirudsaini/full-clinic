<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Super Admin Dashboard
     * ==========================================================
     */
    public function index()
    {
        // Total Doctors
        $totalDoctors = User::where('role', 'doctor')->count();

        // Total Front Desk
        $totalFrontDesk = User::where('role', 'frontdesk')->count();

        return view('super-admin.dashboard', compact(
            'totalDoctors',
            'totalFrontDesk'
        ));
    }
}