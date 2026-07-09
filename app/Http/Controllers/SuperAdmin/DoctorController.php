<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Doctor Management Controller
     * ==========================================================
     */

    /**
     * ==========================================================
     * Display Doctor List
     * ==========================================================
     */
    public function index()
    {
        $doctors = Doctor::with('user')
            ->latest()
            ->paginate(10);

        return view(
            'super-admin.doctors.index',
            compact('doctors')
        );
    }

    /**
     * ==========================================================
     * Show Create Form
     * ==========================================================
     */
    public function create()
    {
        return view('super-admin.doctors.create');
    }

    /**
     * ==========================================================
     * Store Doctor
     * ==========================================================
     */
    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|max:100',

            'email' => 'required|email|unique:users,email',

            'phone' => 'required|max:20',

            'specialization' => 'required',

            'qualification' => 'required',

            'experience' => 'required|integer',

            'consultation_fee' => 'required|numeric',

            'address' => 'required',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Create Login Account
            |--------------------------------------------------------------------------
            */

            $user = User::create([

                'name' => $request->name,

                'email' => $request->email,

                'password' => Hash::make('12345678'),

                'role' => 'doctor',

                'status' => true,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Doctor Code
            |--------------------------------------------------------------------------
            */

            $doctorCode = 'DOC-' . str_pad(
                Doctor::count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            /*
            |--------------------------------------------------------------------------
            | Save Doctor
            |--------------------------------------------------------------------------
            */

            Doctor::create([

                'user_id' => $user->id,

                'doctor_code' => $doctorCode,

                'phone' => $request->phone,

                'specialization' => $request->specialization,

                'qualification' => $request->qualification,

                'experience' => $request->experience,

                'consultation_fee' => $request->consultation_fee,

                'address' => $request->address,

                'status' => true,

            ]);

            DB::commit();

            return redirect()
                ->route('doctors.index')
                ->with('success', 'Doctor Added Successfully.');
                        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

    /**
     * ==========================================================
     * Show Doctor Details
     * ==========================================================
     */
    public function show(string $id)
    {
        return redirect()->route('doctors.index');
    }

    /**
     * ==========================================================
     * Show Edit Doctor Form
     * ==========================================================
     */
    public function edit(string $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        return view(
            'super-admin.doctors.edit',
            compact('doctor')
        );
    }

    /**
     * ==========================================================
     * Update Doctor
     * ==========================================================
     */
    public function update(Request $request, string $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        $request->validate([

            'name' => 'required|max:100',

            'email' => 'required|email|unique:users,email,' . $doctor->user_id,

            'phone' => 'required|max:20',

            'specialization' => 'required',

            'qualification' => 'required',

            'experience' => 'required|integer',

            'consultation_fee' => 'required|numeric',

            'address' => 'required',

            'status' => 'required|boolean',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Update User
            |--------------------------------------------------------------------------
            */

            $doctor->user->update([

                'name' => $request->name,

                'email' => $request->email,

                'status' => $request->status,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Doctor
            |--------------------------------------------------------------------------
            */

            $doctor->update([

                'phone' => $request->phone,

                'specialization' => $request->specialization,

                'qualification' => $request->qualification,

                'experience' => $request->experience,

                'consultation_fee' => $request->consultation_fee,

                'address' => $request->address,

                'status' => $request->status,

            ]);

            DB::commit();

            return redirect()
                ->route('doctors.index')
                ->with('success', 'Doctor Updated Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

        /**
     * ==========================================================
     * Delete Doctor
     * ==========================================================
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {

            // Find Doctor
            $doctor = Doctor::findOrFail($id);

            // Delete User Account
            User::find($doctor->user_id)?->delete();

            // Delete Doctor
            $doctor->delete();

            DB::commit();

            return redirect()
                ->route('doctors.index')
                ->with('success', 'Doctor Deleted Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('doctors.index')
                ->with('error', $e->getMessage());

        }
    }
}