<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\DoctorController;
use App\Http\Controllers\SuperAdmin\FrontDeskController;
use App\Http\Controllers\FrontDesk\PatientController;

/*
|--------------------------------------------------------------------------
| Full Clinic HMS
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Doctors
    |--------------------------------------------------------------------------
    */

    Route::resource('doctors', DoctorController::class);

    /*
    |--------------------------------------------------------------------------
    | Front Desk
    |--------------------------------------------------------------------------
    */

    Route::resource('front-desks', FrontDeskController::class);

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


        /*
|--------------------------------------------------------------------------
| Front Desk Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:frontdesk'])->group(function () {

    // Front Desk Dashboard
    Route::get('/frontdesk/dashboard', function () {
        return view('front-desk.dashboard');
    })->name('frontdesk.dashboard');

    // Patient Management
    Route::resource('patients', PatientController::class);

});

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';