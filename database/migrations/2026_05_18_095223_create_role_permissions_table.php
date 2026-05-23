<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->string('module');       // billing, crm, finance, inventory, staff, settings
            $table->boolean('can_view')->default(0);
            $table->boolean('can_create')->default(0);
            $table->boolean('can_edit')->default(0);
            $table->boolean('can_delete')->default(0);
            $table->timestamps();

            $table->unique(['role_id', 'module']);
        });

        // ── Seed: Admin gets FULL access to everything ──
        $adminId = DB::table('roles')->where('name', 'admin')->value('id');
        $staffId = DB::table('roles')->where('name', 'staff')->value('id');

        $modules = ['billing', 'crm', 'finance', 'inventory', 'staff_hr', 'settings', 'reports'];

        foreach ($modules as $module) {
            // Admin: full access
            DB::table('role_permissions')->insert([
                'role_id'    => $adminId,
                'module'     => $module,
                'can_view'   => 1,
                'can_create' => 1,
                'can_edit'   => 1,
                'can_delete' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Staff: only billing and crm — view + create only
            DB::table('role_permissions')->insert([
                'role_id'    => $staffId,
                'module'     => $module,
                'can_view'   => in_array($module, ['billing', 'crm']) ? 1 : 0,
                'can_create' => in_array($module, ['billing', 'crm']) ? 1 : 0,
                'can_edit'   => 0,
                'can_delete' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void {
        Schema::dropIfExists('role_permissions');
    }
};