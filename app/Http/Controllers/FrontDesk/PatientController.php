<?php

namespace App\Http\Controllers\FrontDesk;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Patient Controller
     * ==========================================================
     */

    /**
     * ==========================================================
     * Display Patient List
     * ==========================================================
     */
    public function index()
    {
        $patients = Patient::latest()
            ->paginate(10);

        return view(
            'front-desk.patients.index',
            compact('patients')
        );
    }

    /**
     * ==========================================================
     * Show Create Form
     * ==========================================================
     */
    public function create()
    {
        return view('front-desk.patients.create');
    }

    /**
     * ==========================================================
     * Store Patient
     * ==========================================================
     */
    public function store(Request $request)
    {
        $request->validate([

            'name'        => 'required|max:100',

            'gender'      => 'required',

            'age'         => 'required|integer|min:0',

            'phone'       => 'required|max:20',

            'email'       => 'nullable|email',

            'blood_group' => 'nullable|max:10',

            'address'     => 'required',

        ]);

        $patientCode = 'PAT-' . str_pad(

            Patient::count() + 1,

            4,

            '0',

            STR_PAD_LEFT

        );

        Patient::create([

            'patient_code' => $patientCode,

            'name'         => $request->name,

            'gender'       => $request->gender,

            'age'          => $request->age,

            'phone'        => $request->phone,

            'email'        => $request->email,

            'blood_group'  => $request->blood_group,

            'address'      => $request->address,

            'status'       => true,

        ]);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient Added Successfully.');
    }

        /**
     * ==========================================================
     * Show Patient
     * ==========================================================
     */
    public function show(string $id)
    {
        return redirect()->route('patients.index');
    }

    /**
     * ==========================================================
     * Show Edit Form
     * ==========================================================
     */
    public function edit(string $id)
    {
        $patient = Patient::findOrFail($id);

        return view(
            'front-desk.patients.edit',
            compact('patient')
        );
    }

    /**
     * ==========================================================
     * Update Patient
     * ==========================================================
     */
    public function update(Request $request, string $id)
    {
        $patient = Patient::findOrFail($id);

        $request->validate([

            'name'        => 'required|max:100',

            'gender'      => 'required',

            'age'         => 'required|integer|min:0',

            'phone'       => 'required|max:20',

            'email'       => 'nullable|email',

            'blood_group' => 'nullable|max:10',

            'address'     => 'required',

            'status'      => 'required|boolean',

        ]);

        $patient->update([

            'name'        => $request->name,

            'gender'      => $request->gender,

            'age'         => $request->age,

            'phone'       => $request->phone,

            'email'       => $request->email,

            'blood_group' => $request->blood_group,

            'address'     => $request->address,

            'status'      => $request->status,

        ]);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient Updated Successfully.');
    }

    /**
     * ==========================================================
     * Delete Patient
     * ==========================================================
     */
    public function destroy(string $id)
    {
        $patient = Patient::findOrFail($id);

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient Deleted Successfully.');
    }
}