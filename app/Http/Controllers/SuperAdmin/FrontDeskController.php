<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\FrontDesk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FrontDeskController extends Controller
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Front Desk Management
     * ==========================================================
     */

    /**
     * ==========================================================
     * Display Front Desk List
     * ==========================================================
     */
    public function index()
    {
        $frontDesks = FrontDesk::with('user')
            ->latest()
            ->paginate(10);

        return view(
            'super-admin.front-desks.index',
            compact('frontDesks')
        );
    }

    /**
     * ==========================================================
     * Show Add Front Desk Form
     * ==========================================================
     */
    public function create()
    {
        return view('super-admin.front-desks.create');
    }

        /**
     * ==========================================================
     * Store Front Desk
     * ==========================================================
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([

            'name'    => 'required|string|max:100',

            'email'   => 'required|email|unique:users,email',

            'phone'   => 'required|max:20',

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

                'name'     => $request->name,

                'email'    => $request->email,

                'password' => Hash::make('12345678'),

                'role'     => 'frontdesk',

                'status'   => true,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Generate Employee Code
            |--------------------------------------------------------------------------
            */

            $employeeCode = 'FD-' . str_pad(

                FrontDesk::count() + 1,

                4,

                '0',

                STR_PAD_LEFT

            );

            /*
            |--------------------------------------------------------------------------
            | Save Front Desk
            |--------------------------------------------------------------------------
            */

            FrontDesk::create([

                'user_id'       => $user->id,

                'employee_code' => $employeeCode,

                'phone'         => $request->phone,

                'address'       => $request->address,

                'status'        => true,

            ]);

            DB::commit();

            return redirect()
                ->route('front-desks.index')
                ->with('success', 'Front Desk Added Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

        /**
     * ==========================================================
     * Show Front Desk Details
     * ==========================================================
     */
    public function show(string $id)
    {
        return redirect()->route('front-desks.index');
    }

    /**
     * ==========================================================
     * Show Edit Front Desk Form
     * ==========================================================
     */
    public function edit(string $id)
    {
        $frontDesk = FrontDesk::with('user')->findOrFail($id);

        return view(
            'super-admin.front-desks.edit',
            compact('frontDesk')
        );
    }

    /**
     * ==========================================================
     * Update Front Desk
     * ==========================================================
     */
    public function update(Request $request, string $id)
    {
        $frontDesk = FrontDesk::with('user')->findOrFail($id);

        $request->validate([

            'name'    => 'required|string|max:100',

            'email'   => 'required|email|unique:users,email,' . $frontDesk->user_id,

            'phone'   => 'required|max:20',

            'address' => 'required',

            'status'  => 'required|boolean',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Update User
            |--------------------------------------------------------------------------
            */

            $frontDesk->user->update([

                'name'   => $request->name,

                'email'  => $request->email,

                'status' => $request->status,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Front Desk
            |--------------------------------------------------------------------------
            */

            $frontDesk->update([

                'phone'   => $request->phone,

                'address' => $request->address,

                'status'  => $request->status,

            ]);

            DB::commit();

            return redirect()
                ->route('front-desks.index')
                ->with('success', 'Front Desk Updated Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

        /**
     * ==========================================================
     * Delete Front Desk
     * ==========================================================
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {

            // Find Front Desk
            $frontDesk = FrontDesk::findOrFail($id);

            // Delete Login User
            User::find($frontDesk->user_id)?->delete();

            // Delete Front Desk Record
            $frontDesk->delete();

            DB::commit();

            return redirect()
                ->route('front-desks.index')
                ->with('success', 'Front Desk Deleted Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('front-desks.index')
                ->with('error', $e->getMessage());

        }
    }
}