<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
    public static array $allSubKeys  = [];
    public static array $subToModule = [];

    public function __construct()
    {
        // Load keys from your config/permissions.php
        self::$allSubKeys  = config('permissions.all_sub_keys', []);
        self::$subToModule = config('permissions.sub_to_module', []);
    }

    /**
     * Show the permissions management page.
     * Eager loads 'permissions' to prevent N+1 query issues.
     */
    public function index()
    {
        $staffMembers = User::where('role', 'staff')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $menuStructure = config('permissions.menu_structure', []);

        return view('admin_panel.roles', compact('staffMembers', 'menuStructure'));
    }

    /**
     * Update permissions for a specific staff member.
     */
    public function update(Request $request, int $staffId)
    {
        $staff = User::findOrFail($staffId);

        if ($staff->isAdmin()) {
            return back()->with('error', 'Administrator permissions cannot be modified.');
        }

        // The array of keys that were checked in the form
        $enabledKeys = $request->input('permissions', []);

        try {
            DB::beginTransaction();

            foreach (self::$allSubKeys as $subKey) {
                // Find the specific row for THIS staff member and THIS module
                RolePermission::updateOrCreate(
                    ['staff_id' => $staff->id, 'module' => $subKey],
                    [
                        'role_id'    => $staff->role_id ?? 2,
                        'can_access' => in_array($subKey, $enabledKeys) ? 1 : 0,
                    ]
                );
            }

            DB::commit();
            return back()->with('success', "Access permissions for \"{$staff->name}\" updated successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating permissions: ' . $e->getMessage());
        }
    }

    /**
     * Helper to check if a module is allowed (Used in Blade or Logic)
     */
    public static function moduleAllowed(int $staffId, string $module): bool
    {
        return RolePermission::where('staff_id', $staffId)
            ->where('module', $module)
            ->where('can_access', 1)
            ->exists();
    }

    /**
     * Helper to check if a specific sub-key is allowed
     */
    public static function subAllowed(int $staffId, string $subKey): bool
    {
        return RolePermission::where('staff_id', $staffId)
            ->where('module', $subKey)
            ->where('can_access', 1)
            ->exists();
    }
}