<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            // Only add if not already there
            if (!Schema::hasColumn('users', 'role_id')) {
                $table->foreignId('role_id')->nullable()->after('email')->constrained('roles')->onDelete('set null');
            }
        });

        // Assign existing admin users (role = 'admin') → role_id of admin role
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $staffRoleId = DB::table('roles')->where('name', 'staff')->value('id');

        // Assign by existing 'role' string column if it exists
        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')->where('role', 'admin')->update(['role_id' => $adminRoleId]);
            DB::table('users')->where('role', 'staff')->update(['role_id' => $staffRoleId]);
            // Any user without a role gets staff by default
            DB::table('users')->whereNull('role_id')->update(['role_id' => $staffRoleId]);
        } else {
            // If no role column, first user is admin, rest are staff
            $firstUser = DB::table('users')->orderBy('id')->first();
            if ($firstUser) {
                DB::table('users')->where('id', $firstUser->id)->update(['role_id' => $adminRoleId]);
                DB::table('users')->where('id', '!=', $firstUser->id)->update(['role_id' => $staffRoleId]);
            }
        }
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};