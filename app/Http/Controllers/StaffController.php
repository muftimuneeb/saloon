<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    /**
     * Show all staff members.
     * Update: Now shows all members so you can actually see registered admins.
     */
    public function index()
    {
        // Fetch all users except maybe the main Super Admin if needed, 
        // but showing all for visibility of registration.
        $staff = Staff::orderBy('name')->get(); 
        return view('admin_panel.staff', compact('staff'));
    }

    /**
     * Create a new staff member and initialize permissions.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6',
            'role'                  => 'required|in:staff,admin',
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'base_salary'           => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Set role_id based on selection (1 for admin, 2 for staff)
            $roleId = ($request->role === 'admin') ? 1 : 2;

            // 1. Create the User
            $newStaff = Staff::create([
                'name'                  => $request->name,
                'email'                 => $request->email,
                'password'              => Hash::make($request->password),
                'role'                  => $request->role,
                'role_id'               => $roleId, 
                'commission_percentage' => $request->commission_percentage,
                'base_salary'           => $request->base_salary,
            ]);

            // 2. Initialize permissions
            // If it's an admin, we might want to give full access (can_access = 1) 
            // otherwise 0 as requested.
            $allSubKeys = config('permissions.all_sub_keys', []);
            foreach ($allSubKeys as $subKey) {
                RolePermission::updateOrCreate(
                    ['staff_id' => $newStaff->id, 'module' => $subKey],
                    [
                        'role_id'    => $roleId,
                        'can_access' => ($request->role === 'admin') ? 1 : 0, 
                    ]
                );
            }

            DB::commit();
            return redirect()->back()->with('success', "Staff member \"{$newStaff->name}\" registered successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating staff: ' . $e->getMessage());
        }
    }

    /**
     * Update existing staff details.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email,' . $id,
            'role'                  => 'required|in:staff,admin',
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'base_salary'           => 'required|numeric|min:0',
            'password'              => 'nullable|min:6',
        ]);

        $staff = Staff::findOrFail($id);

        $data = [
            'name'                  => $request->name,
            'email'                 => $request->email,
            'role'                  => $request->role,
            'role_id'               => ($request->role === 'admin') ? 1 : 2,
            'commission_percentage' => $request->commission_percentage,
            'base_salary'           => $request->base_salary,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);
        return redirect()->back()->with('success', "Record for \"{$staff->name}\" updated!");
    }

    /**
     * Delete staff member.
     */
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);

        // Optional safety: Prevent deleting the currently logged in user
        if (auth()->id() == $id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        try {
            DB::beginTransaction();
            RolePermission::where('staff_id', $staff->id)->delete();
            $staff->delete();
            DB::commit();

            return redirect()->back()->with('success', 'Staff member removed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting staff: ' . $e->getMessage());
        }
    }
}